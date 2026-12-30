<?php

declare(strict_types=1);

namespace Ict\SendPulse\Api;

use Ict\SendPulse\Model\Api\ApiException;
use Magento\Customer\Api\Data\CustomerInterface;

/**
 * Magento -> SendPulse contact synchronization
 *
 * Methods throw on API failure so callers (observers now, a queue consumer or cron later) decide
 * whether to swallow, retry or re-queue the operation.
 */
interface ContactSyncInterface
{
    /**
     * Create or update the customer's contact; existing contacts are updated, not duplicated
     *
     * @param CustomerInterface $customer
     * @return void
     * @throws ApiException
     */
    public function syncCustomer(CustomerInterface $customer): void;

    /**
     * Add (or re-add) a newsletter subscriber to the newsletter mailing list
     *
     * @param string $email
     * @param int $storeId
     * @param int|null $customerId
     * @param string|null $subscribedAt GMT date-time of the subscription (Y-m-d H:i:s); null means now
     * @return void
     * @throws ApiException
     */
    public function subscribe(
        string $email,
        int $storeId,
        ?int $customerId = null,
        ?string $subscribedAt = null
    ): void;

    /**
     * Mark the email as unsubscribed in the newsletter mailing list
     *
     * @param string $email
     * @param int $storeId
     * @return void
     * @throws ApiException
     */
    public function unsubscribe(string $email, int $storeId): void;
}
