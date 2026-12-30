<?php

declare(strict_types=1);

namespace Ict\SendPulse\Model;

use Magento\Framework\Stdlib\DateTime\TimezoneInterface;

/**
 * Value formats shared by the SendPulse payloads
 */
class Formatter
{
    /**
     * @param TimezoneInterface $timezone
     */
    public function __construct(
        private readonly TimezoneInterface $timezone
    ) {
    }

    /**
     * Amount with two decimals and a dot separator, e.g. "1240.00"
     *
     * @param float|string|null $amount
     * @return string
     */
    public function formatPrice($amount): string
    {
        return number_format((float)$amount, 2, '.', '');
    }

    /**
     * GMT date-time as Y-m-d in the store's timezone; today when the date is unknown
     *
     * @param string|null $gmtDateTime
     * @param int $storeId
     * @return string
     */
    public function formatDate(?string $gmtDateTime, int $storeId): string
    {
        $date = null;
        if ($gmtDateTime) {
            try {
                $date = new \DateTime($gmtDateTime, new \DateTimeZone('UTC'));
            } catch (\Exception $e) {
                $date = null;
            }
        }

        return $this->timezone->scopeDate($storeId, $date, true)->format('Y-m-d');
    }

    /**
     * Digits only, matching the stored SendPulse format (e.g. "+34 615 400 599" -> "34615400599")
     *
     * @param string|null $telephone
     * @return string
     */
    public function normalizePhone(?string $telephone): string
    {
        return (string)preg_replace('/\D+/', '', (string)$telephone);
    }

    /**
     * First name and last name joined with a single space
     *
     * @param string|null $firstname
     * @param string|null $lastname
     * @return string
     */
    public function formatName(?string $firstname, ?string $lastname): string
    {
        return (string)preg_replace('/\s+/u', ' ', trim((string)$firstname . ' ' . (string)$lastname));
    }
}
