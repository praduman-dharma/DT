<?php

declare(strict_types=1);

namespace Ict\SendPulse\Observer;

use Ict\SendPulse\Api\ContactSyncInterface;
use Ict\SendPulse\Logger\Logger;
use Ict\SendPulse\Model\Api\ApiException;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * customer_save_after_data_object: sync new and updated customers
 */
class CustomerSaveObserver implements ObserverInterface
{
    /**
     * @param ContactSyncInterface $contactSync
     * @param Logger $logger
     */
    public function __construct(
        private readonly ContactSyncInterface $contactSync,
        private readonly Logger $logger
    ) {
    }

    /**
     * @inheritdoc
     */
    public function execute(Observer $observer): void
    {
        $customer = $observer->getEvent()->getData('customer_data_object');
        if (!$customer instanceof CustomerInterface || !$customer->getEmail()) {
            return;
        }

        try {
            $this->contactSync->syncCustomer($customer);
        } catch (\Throwable $e) {
            // Never break the customer save because of SendPulse
            $this->logger->error('Customer sync failed', [
                'customer_id' => $customer->getId(),
                'email' => $customer->getEmail(),
                'error' => $e->getMessage(),
                'retryable' => $e instanceof ApiException ? $e->isRetryable() : false,
                'request' => $e instanceof ApiException ? $e->getRequestDetails() : [],
            ]);
        }
    }
}
