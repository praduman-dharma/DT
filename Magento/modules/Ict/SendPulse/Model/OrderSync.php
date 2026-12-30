<?php

declare(strict_types=1);

namespace Ict\SendPulse\Model;

use Ict\SendPulse\Api\EventClientInterface;
use Ict\SendPulse\Api\MailingListClientInterface;
use Ict\SendPulse\Api\OrderSyncInterface;
use Ict\SendPulse\Helper\Config;
use Ict\SendPulse\Logger\Logger;
use Magento\Sales\Api\Data\OrderInterface;
use Magento\Sales\Model\ResourceModel\Order\CollectionFactory as OrderCollectionFactory;

/**
 * Sends placed orders to the SendPulse order mailing list and as the SendPulse Purchase event
 */
class OrderSync implements OrderSyncInterface
{
    /**
     * Order mailing list variables, as named in the marketing requirements / SendPulse email templates
     */
    public const VARIABLE_NAME = 'name';
    public const VARIABLE_PHONE = 'phone';
    public const VARIABLE_ORDER_ID = 'order_id';
    public const VARIABLE_ORDER_TOTAL = 'order_total';
    public const VARIABLE_ORDER_DATE = 'order_date';
    public const VARIABLE_ORDER_COUNT = 'order_count';

    /**
     * Variables of the SendPulse default Purchase event besides the product variables (see ProductData)
     */
    public const EVENT_EMAIL = 'email';
    public const EVENT_PHONE = 'phone';
    public const EVENT_ORDER_DATE = 'order_date';

    /**
     * @param MailingListClientInterface $mailingListClient
     * @param EventClientInterface $eventClient
     * @param ContactBuilder $contactBuilder
     * @param ProductData $productData
     * @param Formatter $formatter
     * @param Config $config
     * @param OrderCollectionFactory $orderCollectionFactory
     * @param Logger $logger
     */
    public function __construct(
        private readonly MailingListClientInterface $mailingListClient,
        private readonly EventClientInterface $eventClient,
        private readonly ContactBuilder $contactBuilder,
        private readonly ProductData $productData,
        private readonly Formatter $formatter,
        private readonly Config $config,
        private readonly OrderCollectionFactory $orderCollectionFactory,
        private readonly Logger $logger
    ) {
    }

    /**
     * @inheritdoc
     */
    public function addBuyer(OrderInterface $order): void
    {
        $storeId = (int)$order->getStoreId();
        $listId = $this->config->getOrderMailingListId($storeId);
        if ($listId <= 0 || !$order->getCustomerEmail() || !$this->canSync($storeId)) {
            return;
        }

        $variables = array_filter([
            self::VARIABLE_NAME => $this->getBuyerName($order),
            self::VARIABLE_PHONE => $this->getBuyerPhone($order),
        ], static fn (string $value) => $value !== '') + [
            self::VARIABLE_ORDER_ID => (string)$order->getIncrementId(),
            self::VARIABLE_ORDER_TOTAL => $this->formatter->formatPrice($order->getGrandTotal()),
            self::VARIABLE_ORDER_DATE => $this->formatter->formatDate($order->getCreatedAt(), $storeId),
            self::VARIABLE_ORDER_COUNT => (string)$this->getOrderCount($order),
        ];
        $contact = $this->contactBuilder->build((string)$order->getCustomerEmail(), null, $storeId, $variables);

        $context = $this->getLogContext($order, array_keys($contact->getVariables()));
        $this->logger->info('Order sync started', $context);
        // Adding an email that already exists updates that contact (and its order fields) instead of duplicating it
        $this->mailingListClient->addContacts($listId, [$contact], $storeId);
        $this->logger->info('Order sync succeeded', $context);
    }

    /**
     * @inheritdoc
     */
    public function sendPurchaseEvent(OrderInterface $order): void
    {
        $storeId = (int)$order->getStoreId();
        if (!$this->config->isPurchaseEventEnabled($storeId)
            || !$order->getCustomerEmail()
            || !$this->canSync($storeId)
        ) {
            return;
        }
        $eventUrl = $this->config->getPurchaseEventUrl($storeId);
        if ($eventUrl === '') {
            $this->logger->warning(
                'Purchase event skipped: SendPulse purchase event URL is not configured',
                ['store_id' => $storeId]
            );
            return;
        }

        $data = array_filter([
            self::EVENT_EMAIL => $this->contactBuilder->normalizeEmail((string)$order->getCustomerEmail()),
            self::EVENT_PHONE => $this->getBuyerPhone($order),
        ], static fn (string $value) => $value !== '')
            + $this->productData->getMainItemVariables($order->getItems() ?: [], $storeId)
            + [self::EVENT_ORDER_DATE => $this->formatter->formatDate($order->getCreatedAt(), $storeId)];

        $context = $this->getLogContext($order, array_keys($data));
        $this->logger->info('Purchase event started', $context);
        $this->eventClient->sendEvent($eventUrl, $data, $storeId);
        $this->logger->info('Purchase event succeeded', $context);
    }

    /**
     * Module enabled and API key present for the store
     *
     * @param int $storeId
     * @return bool
     */
    private function canSync(int $storeId): bool
    {
        if (!$this->config->isEnabled($storeId)) {
            return false;
        }
        if ($this->config->getApiKey($storeId) === '') {
            $this->logger->warning('Sync skipped: SendPulse API key is not configured', ['store_id' => $storeId]);
            return false;
        }

        return true;
    }

    /**
     * Buyer first name and last name from the order, falling back to the billing address
     *
     * @param OrderInterface $order
     * @return string
     */
    private function getBuyerName(OrderInterface $order): string
    {
        $name = $this->formatter->formatName($order->getCustomerFirstname(), $order->getCustomerLastname());
        $billing = $order->getBillingAddress();
        if ($name === '' && $billing) {
            $name = $this->formatter->formatName($billing->getFirstname(), $billing->getLastname());
        }

        return $name;
    }

    /**
     * Billing (or shipping) telephone of the order, digits only like the other lists
     *
     * @param OrderInterface $order
     * @return string
     */
    private function getBuyerPhone(OrderInterface $order): string
    {
        $address = $order->getBillingAddress();
        $telephone = $address ? (string)$address->getTelephone() : '';
        if ($telephone === '' && method_exists($order, 'getShippingAddress') && $order->getShippingAddress()) {
            $telephone = (string)$order->getShippingAddress()->getTelephone();
        }

        return $this->formatter->normalizePhone($telephone);
    }

    /**
     * Total orders placed with the buyer's email (logged in and guest), including this one
     *
     * @param OrderInterface $order
     * @return int
     */
    private function getOrderCount(OrderInterface $order): int
    {
        return (int)$this->orderCollectionFactory->create()
            ->addFieldToFilter('customer_email', (string)$order->getCustomerEmail())
            ->getSize();
    }

    /**
     * Log context without variable values (names, phone numbers) or credentials
     *
     * @param OrderInterface $order
     * @param string[] $variables
     * @return array
     */
    private function getLogContext(OrderInterface $order, array $variables): array
    {
        return [
            'order_id' => $order->getIncrementId(),
            'email' => $this->contactBuilder->normalizeEmail((string)$order->getCustomerEmail()),
            'store_id' => (int)$order->getStoreId(),
            'variables' => $variables,
        ];
    }
}
