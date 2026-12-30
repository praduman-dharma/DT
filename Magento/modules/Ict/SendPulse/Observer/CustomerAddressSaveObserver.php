<?php

declare(strict_types=1);

namespace Ict\SendPulse\Observer;

use Ict\SendPulse\Api\ContactSyncInterface;
use Ict\SendPulse\Logger\Logger;
use Ict\SendPulse\Model\Api\ApiException;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Model\Address;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * customer_address_save_commit_after: resync the customer when a default address (telephone) changes
 */
class CustomerAddressSaveObserver implements ObserverInterface
{
    /**
     * @param ContactSyncInterface $contactSync
     * @param CustomerRepositoryInterface $customerRepository
     * @param Logger $logger
     */
    public function __construct(
        private readonly ContactSyncInterface $contactSync,
        private readonly CustomerRepositoryInterface $customerRepository,
        private readonly Logger $logger
    ) {
    }

    /**
     * @inheritdoc
     */
    public function execute(Observer $observer): void
    {
        $address = $observer->getEvent()->getData('customer_address');
        if (!$address instanceof Address || !$address->getCustomerId()) {
            return;
        }

        try {
            $customer = $this->customerRepository->getById((int)$address->getCustomerId());
            $addressId = (string)$address->getId();
            $isDefault = $address->getIsDefaultBilling()
                || $address->getIsDefaultShipping()
                || (string)$customer->getDefaultBilling() === $addressId
                || (string)$customer->getDefaultShipping() === $addressId;
            if ($isDefault) {
                $this->contactSync->syncCustomer($customer);
            }
        } catch (\Throwable $e) {
            $this->logger->error('Customer sync after address save failed', [
                'customer_id' => $address->getCustomerId(),
                'error' => $e->getMessage(),
                'retryable' => $e instanceof ApiException ? $e->isRetryable() : false,
                'request' => $e instanceof ApiException ? $e->getRequestDetails() : [],
            ]);
        }
    }
}
