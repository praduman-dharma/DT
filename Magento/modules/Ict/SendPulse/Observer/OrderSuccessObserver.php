<?php

declare(strict_types=1);

namespace Ict\SendPulse\Observer;

use Ict\SendPulse\Api\AbandonedCartSyncInterface;
use Ict\SendPulse\Api\OrderSyncInterface;
use Ict\SendPulse\Logger\Logger;
use Ict\SendPulse\Model\Api\ApiException;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Sales\Api\Data\OrderInterface;
use Magento\Sales\Api\OrderRepositoryInterface;

/**
 * checkout_onepage_controller_success_action: order success page shown once after the order is placed
 * (a refresh redirects to the cart, so the order is not sent twice)
 */
class OrderSuccessObserver implements ObserverInterface
{
    /**
     * @param OrderSyncInterface $orderSync
     * @param AbandonedCartSyncInterface $abandonedCartSync
     * @param OrderRepositoryInterface $orderRepository
     * @param Logger $logger
     */
    public function __construct(
        private readonly OrderSyncInterface $orderSync,
        private readonly AbandonedCartSyncInterface $abandonedCartSync,
        private readonly OrderRepositoryInterface $orderRepository,
        private readonly Logger $logger
    ) {
    }

    /**
     * @inheritdoc
     */
    public function execute(Observer $observer): void
    {
        $order = $this->getOrder($observer);
        if ($order === null) {
            return;
        }

        // Mailing lists and Purchase event are independent: a failure in one must not stop the others
        try {
            $this->orderSync->addBuyer($order);
        } catch (\Throwable $e) {
            $this->logError('Order sync failed', $order, $e);
        }
        try {
            $this->orderSync->sendPurchaseEvent($order);
        } catch (\Throwable $e) {
            $this->logError('Purchase event failed', $order, $e);
        }
        try {
            $this->abandonedCartSync->removeBuyer($order);
        } catch (\Throwable $e) {
            $this->logError('Abandoned cart removal failed', $order, $e);
        }
    }

    /**
     * Order passed with the event, or loaded from the event's order IDs
     *
     * @param Observer $observer
     * @return OrderInterface|null
     */
    private function getOrder(Observer $observer): ?OrderInterface
    {
        $order = $observer->getEvent()->getData('order');
        if ($order instanceof OrderInterface && $order->getEntityId()) {
            return $order;
        }

        $orderIds = (array)$observer->getEvent()->getData('order_ids');
        $orderId = (int)reset($orderIds);
        if (!$orderId) {
            return null;
        }
        try {
            return $this->orderRepository->get($orderId);
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Never break the success page because of SendPulse; log the full failed request instead
     *
     * @param string $message
     * @param OrderInterface $order
     * @param \Throwable $e
     * @return void
     */
    private function logError(string $message, OrderInterface $order, \Throwable $e): void
    {
        $this->logger->error($message, [
            'order_id' => $order->getIncrementId(),
            'email' => $order->getCustomerEmail(),
            'error' => $e->getMessage(),
            'retryable' => $e instanceof ApiException ? $e->isRetryable() : false,
            'request' => $e instanceof ApiException ? $e->getRequestDetails() : [],
        ]);
    }
}
