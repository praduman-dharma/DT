<?php

declare(strict_types=1);

namespace Ict\SendPulse\Helper;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * Read access to the SendPulse admin configuration
 */
class Config
{
    public const XML_PATH_ENABLED = 'ict_sendpulse/general/enabled';
    public const XML_PATH_API_KEY = 'ict_sendpulse/general/api_key';
    public const XML_PATH_MAILING_LIST_ID = 'ict_sendpulse/general/mailing_list_id';
    public const XML_PATH_NEWSLETTER_MAILING_LIST_ID = 'ict_sendpulse/newsletter/mailing_list_id';
    public const XML_PATH_ORDER_MAILING_LIST_ID = 'ict_sendpulse/order/mailing_list_id';
    public const XML_PATH_PURCHASE_EVENT_ENABLED = 'ict_sendpulse/order/purchase_event_enabled';
    public const XML_PATH_PURCHASE_EVENT_URL = 'ict_sendpulse/order/purchase_event_url';
    public const XML_PATH_ABANDONED_CART_MAILING_LIST_ID = 'ict_sendpulse/abandoned_cart/mailing_list_id';
    public const XML_PATH_ABANDONED_CART_EVENT_ENABLED = 'ict_sendpulse/abandoned_cart/event_enabled';
    public const XML_PATH_ABANDONED_CART_EVENT_URL = 'ict_sendpulse/abandoned_cart/event_url';
    public const XML_PATH_ABANDONED_CART_DELAY = 'ict_sendpulse/abandoned_cart/delay_minutes';
    public const DEFAULT_ABANDONED_CART_DELAY = 60;
    public const XML_PATH_DEBUG = 'ict_sendpulse/general/debug';

    /**
     * @param ScopeConfigInterface $scopeConfig
     * @param EncryptorInterface $encryptor
     */
    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly EncryptorInterface $encryptor
    ) {
    }

    /**
     * Is the integration switched on for the store
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_PATH_ENABLED, ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * Decrypted static API key, empty string when not configured
     *
     * @param int|null $storeId
     * @return string
     */
    public function getApiKey(?int $storeId = null): string
    {
        $value = (string)$this->scopeConfig->getValue(self::XML_PATH_API_KEY, ScopeInterface::SCOPE_STORE, $storeId);

        return $value === '' ? '' : trim((string)$this->encryptor->decrypt($value));
    }

    /**
     * SendPulse mailing list (address book) ID, 0 when not configured
     *
     * @param int|null $storeId
     * @return int
     */
    public function getMailingListId(?int $storeId = null): int
    {
        return (int)$this->scopeConfig->getValue(
            self::XML_PATH_MAILING_LIST_ID,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * SendPulse mailing list (address book) ID for newsletter subscribers, 0 when not configured
     *
     * @param int|null $storeId
     * @return int
     */
    public function getNewsletterMailingListId(?int $storeId = null): int
    {
        return (int)$this->scopeConfig->getValue(
            self::XML_PATH_NEWSLETTER_MAILING_LIST_ID,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * SendPulse mailing list (address book) ID for buyers of placed orders, 0 when not configured
     *
     * @param int|null $storeId
     * @return int
     */
    public function getOrderMailingListId(?int $storeId = null): int
    {
        return (int)$this->scopeConfig->getValue(
            self::XML_PATH_ORDER_MAILING_LIST_ID,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Send the SendPulse Purchase event for placed orders
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isPurchaseEventEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_PURCHASE_EVENT_ENABLED,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * SendPulse Purchase event URL (Automation360 > Events Manager), empty string when not configured
     *
     * @param int|null $storeId
     * @return string
     */
    public function getPurchaseEventUrl(?int $storeId = null): string
    {
        return trim((string)$this->scopeConfig->getValue(
            self::XML_PATH_PURCHASE_EVENT_URL,
            ScopeInterface::SCOPE_STORE,
            $storeId
        ));
    }

    /**
     * SendPulse mailing list (address book) ID for abandoned carts, 0 when not configured
     *
     * @param int|null $storeId
     * @return int
     */
    public function getAbandonedCartMailingListId(?int $storeId = null): int
    {
        return (int)$this->scopeConfig->getValue(
            self::XML_PATH_ABANDONED_CART_MAILING_LIST_ID,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Send the SendPulse Abandoned cart event for abandoned carts
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isAbandonedCartEventEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ABANDONED_CART_EVENT_ENABLED,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * SendPulse Abandoned cart event URL (Automation360 > Events Manager), empty string when not configured
     *
     * @param int|null $storeId
     * @return string
     */
    public function getAbandonedCartEventUrl(?int $storeId = null): string
    {
        return trim((string)$this->scopeConfig->getValue(
            self::XML_PATH_ABANDONED_CART_EVENT_URL,
            ScopeInterface::SCOPE_STORE,
            $storeId
        ));
    }

    /**
     * Minutes without cart changes after which a cart counts as abandoned
     *
     * @param int|null $storeId
     * @return int
     */
    public function getAbandonedCartDelay(?int $storeId = null): int
    {
        $minutes = (int)$this->scopeConfig->getValue(
            self::XML_PATH_ABANDONED_CART_DELAY,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );

        return $minutes > 0 ? $minutes : self::DEFAULT_ABANDONED_CART_DELAY;
    }

    /**
     * Log full request/response details of successful API calls
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isDebugEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_PATH_DEBUG, ScopeInterface::SCOPE_STORE, $storeId);
    }
}
