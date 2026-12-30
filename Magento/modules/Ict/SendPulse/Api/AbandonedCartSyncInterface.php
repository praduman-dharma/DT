<?php

declare(strict_types=1);

namespace Ict\SendPulse\Api;

use Ict\SendPulse\Model\Api\ApiException;
use Magento\Sales\Api\Data\OrderInterface;

/**
 * Abandoned carts -> SendPulse: abandoned cart mailing list and Abandoned cart event
 */
interface AbandonedCartSyncInterface
{
    /**
     * Send the carts that became abandoned since the last run, in every store where it is configured
     *
     * Failures of single carts are logged and retried on the next run.
     *
     * @return void
     */
    public function sendAbandonedCarts(): void;

    /**
     * Remove the buyer from the abandoned cart mailing list after they placed an order
     *
     * @param OrderInterface $order
     * @return void
     * @throws ApiException
     */
    public function removeBuyer(OrderInterface $order): void;
}
