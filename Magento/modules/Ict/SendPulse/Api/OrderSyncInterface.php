<?php

declare(strict_types=1);

namespace Ict\SendPulse\Api;

use Ict\SendPulse\Model\Api\ApiException;
use Magento\Sales\Api\Data\OrderInterface;

/**
 * Placed order -> SendPulse: order mailing list and Purchase event, each configured and sent independently
 *
 * Methods throw on API failure so callers decide whether to swallow, retry or re-queue the operation.
 */
interface OrderSyncInterface
{
    /**
     * Add or update the buyer in the order mailing list with the order data
     *
     * @param OrderInterface $order
     * @return void
     * @throws ApiException
     */
    public function addBuyer(OrderInterface $order): void;

    /**
     * Send the SendPulse Purchase event for the order
     *
     * @param OrderInterface $order
     * @return void
     * @throws ApiException
     */
    public function sendPurchaseEvent(OrderInterface $order): void;
}
