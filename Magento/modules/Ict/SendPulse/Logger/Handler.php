<?php

declare(strict_types=1);

namespace Ict\SendPulse\Logger;

use Magento\Framework\Logger\Handler\Base;
use Monolog\Logger as MonologLogger;

/**
 * Writes SendPulse integration messages to var/log/ict_sendpulse.log
 */
class Handler extends Base
{
    /**
     * @var int
     */
    protected $loggerType = MonologLogger::INFO;

    /**
     * @var string
     */
    protected $fileName = '/var/log/ict_sendpulse.log';
}
