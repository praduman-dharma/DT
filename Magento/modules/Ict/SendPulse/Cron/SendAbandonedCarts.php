<?php

declare(strict_types=1);

namespace Ict\SendPulse\Cron;

use Ict\SendPulse\Api\AbandonedCartSyncInterface;
use Ict\SendPulse\Logger\Logger;

/**
 * Every 5 minutes: send carts that became abandoned to SendPulse
 */
class SendAbandonedCarts
{
    /**
     * @param AbandonedCartSyncInterface $abandonedCartSync
     * @param Logger $logger
     */
    public function __construct(
        private readonly AbandonedCartSyncInterface $abandonedCartSync,
        private readonly Logger $logger
    ) {
    }

    /**
     * Send the due abandoned cart events to SendPulse
     *
     * @return void
     */
    public function execute(): void
    {
        try {
            $this->abandonedCartSync->sendAbandonedCarts();
        } catch (\Throwable $e) {
            $this->logger->error('Abandoned cart cron failed', ['error' => $e->getMessage()]);
        }
    }
}
