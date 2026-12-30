<?php

declare(strict_types=1);

namespace Ict\SendPulse\Observer;

use Ict\SendPulse\Api\ContactSyncInterface;
use Ict\SendPulse\Logger\Logger;
use Ict\SendPulse\Model\Api\ApiException;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Newsletter\Model\Subscriber;

/**
 * newsletter_subscriber_delete_commit_after: a deleted active subscriber is unsubscribed in SendPulse
 */
class SubscriberDeleteObserver implements ObserverInterface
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
        $subscriber = $observer->getEvent()->getData('subscriber');
        if (!$subscriber instanceof Subscriber
            || !$subscriber->getSubscriberEmail()
            || (int)$subscriber->getSubscriberStatus() !== Subscriber::STATUS_SUBSCRIBED
        ) {
            return;
        }

        $email = (string)$subscriber->getSubscriberEmail();
        try {
            $this->contactSync->unsubscribe($email, (int)$subscriber->getStoreId());
        } catch (\Throwable $e) {
            $this->logger->error('Newsletter sync after subscriber delete failed', [
                'email' => $email,
                'error' => $e->getMessage(),
                'retryable' => $e instanceof ApiException ? $e->isRetryable() : false,
                'request' => $e instanceof ApiException ? $e->getRequestDetails() : [],
            ]);
        }
    }
}
