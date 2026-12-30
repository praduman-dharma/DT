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
 * newsletter_subscriber_save_commit_after: new subscriptions, status changes and unsubscribes
 */
class SubscriberSaveObserver implements ObserverInterface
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
        if (!$subscriber instanceof Subscriber || !$subscriber->getSubscriberEmail()) {
            return;
        }

        $email = (string)$subscriber->getSubscriberEmail();
        $storeId = (int)$subscriber->getStoreId();
        $status = (int)$subscriber->getSubscriberStatus();

        try {
            switch ($status) {
                case Subscriber::STATUS_SUBSCRIBED:
                    $this->unsubscribePreviousEmail($subscriber, $storeId);
                    $customerId = (int)$subscriber->getCustomerId();
                    // change_status_at is set by Magento only when the status changes, so re-saves keep the date
                    $this->contactSync->subscribe(
                        $email,
                        $storeId,
                        $customerId ?: null,
                        $subscriber->getChangeStatusAt() ?: null
                    );
                    break;
                case Subscriber::STATUS_UNSUBSCRIBED:
                    $this->contactSync->unsubscribe($email, $storeId);
                    break;
                default:
                    // Not active / unconfirmed: wait until the subscription is confirmed
                    $this->logger->info('Newsletter sync skipped: subscription not confirmed', [
                        'email' => $email,
                        'status' => $status,
                    ]);
            }
        } catch (\Throwable $e) {
            // Never break the newsletter operation because of SendPulse
            $this->logger->error('Newsletter sync failed', [
                'email' => $email,
                'status' => $status,
                'error' => $e->getMessage(),
                'retryable' => $e instanceof ApiException ? $e->isRetryable() : false,
                'request' => $e instanceof ApiException ? $e->getRequestDetails() : [],
            ]);
        }
    }

    /**
     * When a subscribed customer changes their email, unsubscribe the old address
     *
     * @param Subscriber $subscriber
     * @param int $storeId
     * @return void
     * @throws ApiException
     */
    private function unsubscribePreviousEmail(Subscriber $subscriber, int $storeId): void
    {
        $previousEmail = (string)$subscriber->getOrigData('subscriber_email');
        $previousStatus = (int)$subscriber->getOrigData('subscriber_status');
        if ($previousEmail !== ''
            && $previousStatus === Subscriber::STATUS_SUBSCRIBED
            && strcasecmp($previousEmail, (string)$subscriber->getSubscriberEmail()) !== 0
        ) {
            $this->contactSync->unsubscribe($previousEmail, $storeId);
        }
    }
}
