<?php

declare(strict_types=1);

namespace Ict\SendPulse\Model;

use Ict\SendPulse\Api\AbandonedCartSyncInterface;
use Ict\SendPulse\Api\EventClientInterface;
use Ict\SendPulse\Api\MailingListClientInterface;
use Ict\SendPulse\Helper\Config;
use Ict\SendPulse\Logger\Logger;
use Ict\SendPulse\Model\Api\ApiException;
use Ict\SendPulse\Model\ResourceModel\AbandonedCart as AbandonedCartResource;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Stdlib\DateTime\DateTime;
use Magento\Quote\Model\Quote;
use Magento\Quote\Model\ResourceModel\Quote\CollectionFactory as QuoteCollectionFactory;
use Magento\Sales\Api\Data\OrderInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Sends abandoned carts to the SendPulse abandoned cart mailing list and as the Abandoned cart event
 */
class AbandonedCartSync implements AbandonedCartSyncInterface
{
    /**
     * Only carts that became abandoned within this many hours are sent, so enabling the feature (or a cron
     * outage) does not send old carts
     */
    public const MAX_CART_AGE_HOURS = 24;

    /**
     * Carts handled per store and run (the cron runs every 5 minutes)
     */
    public const BATCH_SIZE = 100;

    /**
     * Variables of the SendPulse Abandoned cart event besides the product variables (see ProductData)
     */
    public const VARIABLE_EMAIL = 'email';
    public const VARIABLE_NAME = 'name';
    public const VARIABLE_PHONE = 'phone';
    public const VARIABLE_DATE = 'date';

    /**
     * @param MailingListClientInterface $mailingListClient
     * @param EventClientInterface $eventClient
     * @param ContactBuilder $contactBuilder
     * @param ProductData $productData
     * @param Formatter $formatter
     * @param Config $config
     * @param AbandonedCartResource $abandonedCartResource
     * @param QuoteCollectionFactory $quoteCollectionFactory
     * @param CustomerRepositoryInterface $customerRepository
     * @param StoreManagerInterface $storeManager
     * @param DateTime $dateTime
     * @param Logger $logger
     */
    public function __construct(
        private readonly MailingListClientInterface $mailingListClient,
        private readonly EventClientInterface $eventClient,
        private readonly ContactBuilder $contactBuilder,
        private readonly ProductData $productData,
        private readonly Formatter $formatter,
        private readonly Config $config,
        private readonly AbandonedCartResource $abandonedCartResource,
        private readonly QuoteCollectionFactory $quoteCollectionFactory,
        private readonly CustomerRepositoryInterface $customerRepository,
        private readonly StoreManagerInterface $storeManager,
        private readonly DateTime $dateTime,
        private readonly Logger $logger
    ) {
    }

    /**
     * @inheritdoc
     */
    public function sendAbandonedCarts(): void
    {
        foreach ($this->storeManager->getStores() as $store) {
            $storeId = (int)$store->getId();
            if (!$this->config->isEnabled($storeId) || $this->config->getApiKey($storeId) === '') {
                continue;
            }
            $listId = $this->config->getAbandonedCartMailingListId($storeId);
            $eventUrl = $this->getEventUrl($storeId);
            if ($listId <= 0 && $eventUrl === '') {
                continue;
            }

            foreach ($this->getAbandonedCarts($storeId) as $quote) {
                try {
                    $this->sendCart($quote, $storeId, $listId, $eventUrl);
                } catch (\Throwable $e) {
                    // Not recorded as sent, so the cart is retried on the next run
                    $this->logger->error('Abandoned cart sync failed', [
                        'quote_id' => (int)$quote->getId(),
                        'email' => $quote->getCustomerEmail(),
                        'error' => $e->getMessage(),
                        'retryable' => $e instanceof ApiException ? $e->isRetryable() : false,
                        'request' => $e instanceof ApiException ? $e->getRequestDetails() : [],
                    ]);
                }
            }
        }
    }

    /**
     * @inheritdoc
     */
    public function removeBuyer(OrderInterface $order): void
    {
        $storeId = (int)$order->getStoreId();
        $listId = $this->config->getAbandonedCartMailingListId($storeId);
        if ($listId <= 0
            || !$order->getCustomerEmail()
            || !$this->config->isEnabled($storeId)
            || $this->config->getApiKey($storeId) === ''
        ) {
            return;
        }

        $email = $this->contactBuilder->normalizeEmail((string)$order->getCustomerEmail());
        if (!$this->abandonedCartResource->hasActive($email)) {
            return;
        }

        $context = ['order_id' => $order->getIncrementId(), 'email' => $email, 'store_id' => $storeId];
        $this->logger->info('Abandoned cart removal started', $context);
        // Deleted rather than unsubscribed: an unsubscribed contact could not be added again for a later cart
        $this->mailingListClient->deleteContacts($listId, [$email], $storeId);
        $this->abandonedCartResource->markRemoved($email, $this->dateTime->gmtDate());
        $this->logger->info('Abandoned cart removal succeeded', $context);
    }

    /**
     * Event URL when the Abandoned cart event is enabled, empty string otherwise
     *
     * @param int $storeId
     * @return string
     */
    private function getEventUrl(int $storeId): string
    {
        if (!$this->config->isAbandonedCartEventEnabled($storeId)) {
            return '';
        }
        $eventUrl = $this->config->getAbandonedCartEventUrl($storeId);
        if ($eventUrl === '') {
            $this->logger->warning(
                'Abandoned cart event skipped: SendPulse abandoned cart event URL is not configured',
                ['store_id' => $storeId]
            );
        }

        return $eventUrl;
    }

    /**
     * Active carts with an email and items, unchanged for the configured delay, not yet sent in this state
     *
     * @param int $storeId
     * @return Quote[]
     */
    private function getAbandonedCarts(int $storeId): array
    {
        $now = (int)$this->dateTime->gmtTimestamp();
        $abandonedBefore = $now - $this->config->getAbandonedCartDelay($storeId) * 60;
        $abandonedAfter = $abandonedBefore - self::MAX_CART_AGE_HOURS * 3600;

        $collection = $this->quoteCollectionFactory->create();
        $collection->addFieldToFilter('main_table.store_id', $storeId)
            ->addFieldToFilter('main_table.is_active', 1)
            ->addFieldToFilter('main_table.items_count', ['gt' => 0])
            ->addFieldToFilter('main_table.customer_email', ['neq' => ''])
            ->addFieldToFilter('main_table.updated_at', ['lteq' => gmdate('Y-m-d H:i:s', $abandonedBefore)])
            ->addFieldToFilter('main_table.updated_at', ['gt' => gmdate('Y-m-d H:i:s', $abandonedAfter)])
            ->setOrder('main_table.updated_at', 'ASC')
            ->setPageSize(self::BATCH_SIZE);
        $this->abandonedCartResource->excludeUnchangedSentCarts($collection->getSelect());

        return $collection->getItems();
    }

    /**
     * Send one cart to the mailing list and/or as the event, then record it as sent
     *
     * @param Quote $quote
     * @param int $storeId
     * @param int $listId 0 when the mailing list is not configured
     * @param string $eventUrl Empty when the event is not enabled
     * @return void
     * @throws ApiException
     */
    private function sendCart(Quote $quote, int $storeId, int $listId, string $eventUrl): void
    {
        $quoteId = (int)$quote->getId();
        $items = $quote->getAllVisibleItems();
        if (!$items) {
            return;
        }

        $now = $this->dateTime->gmtDate();
        $itemsHash = $this->getItemsHash($items);
        if ($this->abandonedCartResource->getSentItemsHash($quoteId) === $itemsHash) {
            // Same cart as already sent (e.g. the cart page was only viewed): "the same cart is sent once"
            $this->abandonedCartResource->markProcessed($quoteId, $now);
            return;
        }

        $email = $this->contactBuilder->normalizeEmail((string)$quote->getCustomerEmail());
        $cartVariables = $this->productData->getMainItemVariables($items, $storeId)
            + [self::VARIABLE_DATE => $this->formatter->formatDate($quote->getUpdatedAt(), $storeId)];
        // Customer account name/phone first, cart (checkout address) values for guests or when missing
        $variables = $this->contactBuilder->build($email, $this->getCustomer($quote), $storeId)->getVariables()
            + $this->getQuoteBuyerVariables($quote)
            + $cartVariables;
        $contact = $this->contactBuilder->build($email, null, $storeId, $variables);

        $context = [
            'quote_id' => $quoteId,
            'email' => $email,
            'store_id' => $storeId,
            'variables' => array_keys($variables),
        ];
        $this->logger->info('Abandoned cart sync started', $context);
        if ($listId > 0) {
            $this->mailingListClient->addContacts($listId, [$contact], $storeId);
        }
        if ($eventUrl !== '') {
            $eventData = [self::VARIABLE_EMAIL => $email];
            if (isset($variables[self::VARIABLE_PHONE])) {
                $eventData[self::VARIABLE_PHONE] = $variables[self::VARIABLE_PHONE];
            }
            $this->eventClient->sendEvent($eventUrl, $eventData + $cartVariables, $storeId);
        }
        $this->abandonedCartResource->markSent($quoteId, $email, $itemsHash, $now);
        $this->logger->info('Abandoned cart sync succeeded', $context);
    }

    /**
     * Identity of the cart contents: a different hash means the cart changed and counts as a new cart
     *
     * @param Quote\Item[] $items
     * @return string
     */
    private function getItemsHash(array $items): string
    {
        $lines = [];
        foreach ($items as $item) {
            $lines[] = $item->getProductId() . '|' . $item->getSku() . '|' . (float)$item->getQty();
        }
        sort($lines);

        return hash('sha256', implode(';', $lines));
    }

    /**
     * Customer account of a logged-in buyer's cart
     *
     * @param Quote $quote
     * @return CustomerInterface|null
     */
    private function getCustomer(Quote $quote): ?CustomerInterface
    {
        $customerId = (int)$quote->getCustomerId();
        if (!$customerId) {
            return null;
        }
        try {
            return $this->customerRepository->getById($customerId);
        } catch (NoSuchEntityException $e) {
            return null;
        }
    }

    /**
     * Name and phone entered in the cart (checkout addresses); empty values are left out
     *
     * @param Quote $quote
     * @return array<string, string>
     */
    private function getQuoteBuyerVariables(Quote $quote): array
    {
        $billing = $quote->getBillingAddress();
        $shipping = $quote->getShippingAddress();
        $name = $this->formatter->formatName($quote->getCustomerFirstname(), $quote->getCustomerLastname());
        if ($name === '' && $billing) {
            $name = $this->formatter->formatName($billing->getFirstname(), $billing->getLastname());
        }
        $phone = $this->formatter->normalizePhone(
            ($billing ? $billing->getTelephone() : '') ?: ($shipping ? $shipping->getTelephone() : '')
        );

        return array_filter(
            [self::VARIABLE_NAME => $name, self::VARIABLE_PHONE => $phone],
            static fn (string $value) => $value !== ''
        );
    }
}
