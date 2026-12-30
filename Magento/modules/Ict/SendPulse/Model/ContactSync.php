<?php

declare(strict_types=1);

namespace Ict\SendPulse\Model;

use Ict\SendPulse\Api\ContactSyncInterface;
use Ict\SendPulse\Api\MailingListClientInterface;
use Ict\SendPulse\Helper\Config;
use Ict\SendPulse\Logger\Logger;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Orchestrates Magento -> SendPulse synchronization; HTTP details live in the API client
 */
class ContactSync implements ContactSyncInterface
{
    /**
     * Newsletter subscription date (store-local Y-m-d), as named in the SendPulse email templates
     */
    public const VARIABLE_SIGNUP_DATE = 'signup_date';

    /**
     * Operations successfully sent in this request, to avoid duplicate calls when several events fire for one save
     *
     * @var array<string, bool>
     */
    private array $processed = [];

    /**
     * @param MailingListClientInterface $client
     * @param ContactBuilder $contactBuilder
     * @param Config $config
     * @param CustomerRepositoryInterface $customerRepository
     * @param StoreManagerInterface $storeManager
     * @param TimezoneInterface $timezone
     * @param Logger $logger
     */
    public function __construct(
        private readonly MailingListClientInterface $client,
        private readonly ContactBuilder $contactBuilder,
        private readonly Config $config,
        private readonly CustomerRepositoryInterface $customerRepository,
        private readonly StoreManagerInterface $storeManager,
        private readonly TimezoneInterface $timezone,
        private readonly Logger $logger
    ) {
    }

    /**
     * @inheritdoc
     */
    public function syncCustomer(CustomerInterface $customer): void
    {
        $storeId = $this->resolveCustomerStoreId($customer);
        $listId = $this->config->getMailingListId($storeId);
        if (!$this->canSync($storeId, $listId, 'mailing list ID')) {
            return;
        }

        $contact = $this->contactBuilder->build((string)$customer->getEmail(), $customer, $storeId);
        $operationKey = $this->getOperationKey('add', $listId, $contact, $storeId);
        if (isset($this->processed[$operationKey])) {
            return;
        }

        $context = $this->getLogContext($contact, $storeId, ['customer_id' => $customer->getId()]);
        $this->logger->info('Customer sync started', $context);

        // Adding an email that already exists updates that contact instead of creating a duplicate
        $this->client->addContacts($listId, [$contact], $storeId);
        $this->logger->info('Customer sync succeeded', $context);
        $this->processed[$operationKey] = true;
    }

    /**
     * @inheritdoc
     */
    public function subscribe(
        string $email,
        int $storeId,
        ?int $customerId = null,
        ?string $subscribedAt = null
    ): void {
        $listId = $this->config->getNewsletterMailingListId($storeId);
        if (!$this->canSync($storeId, $listId, 'newsletter mailing list ID')) {
            return;
        }

        $contact = $this->contactBuilder->build(
            $email,
            $this->getCustomer($customerId),
            $storeId,
            [self::VARIABLE_SIGNUP_DATE => $this->formatSignupDate($subscribedAt, $storeId)]
        );
        $operationKey = $this->getOperationKey('add', $listId, $contact, $storeId);
        if (isset($this->processed[$operationKey])) {
            return;
        }

        $context = $this->getLogContext($contact, $storeId, ['customer_id' => $customerId]);
        $this->logger->info('Newsletter subscribe sync started', $context);
        // Adding an email that already exists updates that contact instead of creating a duplicate
        $this->client->addContacts($listId, [$contact], $storeId);
        $this->logger->info('Newsletter subscribe sync succeeded', $context);
        $this->processed[$operationKey] = true;
    }

    /**
     * @inheritdoc
     */
    public function unsubscribe(string $email, int $storeId): void
    {
        $listId = $this->config->getNewsletterMailingListId($storeId);
        if (!$this->canSync($storeId, $listId, 'newsletter mailing list ID')) {
            return;
        }

        $contact = $this->contactBuilder->build($email, null, $storeId);
        $operationKey = $this->getOperationKey('unsubscribe', $listId, $contact, $storeId);
        if (isset($this->processed[$operationKey])) {
            return;
        }

        $context = $this->getLogContext($contact, $storeId);
        $this->logger->info('Newsletter unsubscribe sync started', $context);
        $this->client->unsubscribe($listId, [$contact->getEmail()], $storeId);
        $this->logger->info('Newsletter unsubscribe sync succeeded', $context);
        $this->processed[$operationKey] = true;
    }

    /**
     * Module enabled, credentials present and the target mailing list configured for the store
     *
     * @param int $storeId
     * @param int $mailingListId
     * @param string $listSetting Name of the list setting, used in the log entry when it is missing
     * @return bool
     */
    private function canSync(int $storeId, int $mailingListId, string $listSetting): bool
    {
        if (!$this->config->isEnabled($storeId)) {
            return false;
        }
        if ($this->config->getApiKey($storeId) === '') {
            $this->logger->warning('Sync skipped: SendPulse API key is not configured', ['store_id' => $storeId]);
            return false;
        }
        if ($mailingListId <= 0) {
            $this->logger->warning(
                sprintf('Sync skipped: SendPulse %s is not configured', $listSetting),
                ['store_id' => $storeId]
            );
            return false;
        }

        return true;
    }

    /**
     * Customers created in the admin have store_id 0; use their website's default store config instead
     *
     * @param CustomerInterface $customer
     * @return int
     */
    private function resolveCustomerStoreId(CustomerInterface $customer): int
    {
        $storeId = (int)$customer->getStoreId();
        if ($storeId > 0) {
            return $storeId;
        }
        try {
            $store = $this->storeManager->getWebsite((int)$customer->getWebsiteId())->getDefaultStore();
            return $store ? (int)$store->getId() : 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Subscription date in the store's timezone (Y-m-d); today when the subscription date is unknown
     *
     * @param string|null $subscribedAt GMT date-time
     * @param int $storeId
     * @return string
     */
    private function formatSignupDate(?string $subscribedAt, int $storeId): string
    {
        $date = null;
        if ($subscribedAt) {
            try {
                $date = new \DateTime($subscribedAt, new \DateTimeZone('UTC'));
            } catch (\Exception $e) {
                $date = null;
            }
        }

        return $this->timezone->scopeDate($storeId, $date, true)->format('Y-m-d');
    }

    /**
     * Load the customer linked to a newsletter subscriber
     *
     * @param int|null $customerId
     * @return CustomerInterface|null
     */
    private function getCustomer(?int $customerId): ?CustomerInterface
    {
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
     * Identity of an operation, used to skip identical calls repeated within one request
     *
     * @param string $operation
     * @param int $mailingListId
     * @param Contact $contact
     * @param int $storeId
     * @return string
     */
    private function getOperationKey(string $operation, int $mailingListId, Contact $contact, int $storeId): string
    {
        $variables = $contact->getVariables();
        ksort($variables);

        return hash(
            'sha256',
            implode('|', [$operation, $mailingListId, $storeId, $contact->getEmail(), json_encode($variables)])
        );
    }

    /**
     * Log context without variable values (names, phone numbers) or credentials
     *
     * @param Contact $contact
     * @param int $storeId
     * @param array $extra
     * @return array
     */
    private function getLogContext(Contact $contact, int $storeId, array $extra = []): array
    {
        return array_merge([
            'email' => $contact->getEmail(),
            'store_id' => $storeId,
            'variables' => array_keys($contact->getVariables()),
        ], array_filter($extra, static fn ($value) => $value !== null));
    }
}
