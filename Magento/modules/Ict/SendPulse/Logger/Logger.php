<?php

declare(strict_types=1);

namespace Ict\SendPulse\Logger;

use Monolog\Logger as MonologLogger;

/**
 * Dedicated SendPulse logger (handlers are configured in etc/di.xml)
 *
 * Extends Monolog directly rather than Magento\Framework\Logger\Monolog so the core system/debug
 * handlers configured for that class are not inherited and nothing is duplicated into system.log.
 */
class Logger extends MonologLogger
{
}
