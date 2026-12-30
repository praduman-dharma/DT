<?php

declare(strict_types=1);

namespace Ict\SendPulse\Model\Api;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Phrase;

/**
 * SendPulse API failure (transport error, HTTP error or "result": false)
 */
class ApiException extends LocalizedException
{
    /**
     * @param Phrase $phrase
     * @param int $httpStatus 0 for transport/configuration errors
     * @param array $requestDetails Request/response data for debugging, without credentials
     * @param \Exception|null $cause
     */
    public function __construct(
        Phrase $phrase,
        private readonly int $httpStatus = 0,
        private readonly array $requestDetails = [],
        ?\Exception $cause = null
    ) {
        parent::__construct($phrase, $cause);
    }

    /**
     * HTTP status returned by SendPulse, 0 when no response was received
     *
     * @return int
     */
    public function getHttpStatus(): int
    {
        return $this->httpStatus;
    }

    /**
     * Method, URL, headers (API key masked), request body and response of the failed call
     *
     * @return array
     */
    public function getRequestDetails(): array
    {
        return $this->requestDetails;
    }

    /**
     * Whether retrying the same request later may succeed (network error, rate limit, server error)
     *
     * @return bool
     */
    public function isRetryable(): bool
    {
        return $this->httpStatus === 0 || $this->httpStatus === 429 || $this->httpStatus >= 500;
    }
}
