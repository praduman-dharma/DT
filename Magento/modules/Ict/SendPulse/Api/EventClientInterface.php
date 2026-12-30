<?php

declare(strict_types=1);

namespace Ict\SendPulse\Api;

use Ict\SendPulse\Model\Api\ApiException;

/**
 * SendPulse Automation360 events
 *
 * @see https://sendpulse.com/knowledge-base/email-service/automation360/sending-events-to-sendpulse-email-service-bypassing-authorization
 */
interface EventClientInterface
{
    /**
     * POST the event data to the event URL from SendPulse Automation360 > Events Manager
     *
     * @param string $eventUrl https://events.sendpulse.com/events/...
     * @param array $data Event variables; must contain "email" or "phone" to identify the contact
     * @param int|null $storeId
     * @return void
     * @throws ApiException
     */
    public function sendEvent(string $eventUrl, array $data, ?int $storeId = null): void;
}
