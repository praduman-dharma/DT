<?php

declare(strict_types=1);

namespace Ict\SendPulse\Model\ResourceModel;

use Magento\Framework\App\ResourceConnection;
use Magento\Framework\DB\Adapter\AdapterInterface;
use Magento\Framework\DB\Select;

/**
 * Carts already sent to SendPulse as abandoned (table ict_sendpulse_abandoned_cart)
 */
class AbandonedCart
{
    public const TABLE = 'ict_sendpulse_abandoned_cart';

    /**
     * @param ResourceConnection $resource
     */
    public function __construct(
        private readonly ResourceConnection $resource
    ) {
    }

    /**
     * Restrict a quote select to carts that were never sent, or updated after they were last checked
     *
     * @param Select $select Select on the quote table aliased "main_table"
     * @return void
     */
    public function excludeUnchangedSentCarts(Select $select): void
    {
        $select->joinLeft(
            ['sendpulse' => $this->getTable()],
            'sendpulse.quote_id = main_table.entity_id',
            []
        )->where('sendpulse.entity_id IS NULL OR sendpulse.processed_at < main_table.updated_at');
    }

    /**
     * Hash of the cart lines last sent for the quote, null when the quote was never sent
     *
     * @param int $quoteId
     * @return string|null
     */
    public function getSentItemsHash(int $quoteId): ?string
    {
        $connection = $this->getConnection();
        $hash = $connection->fetchOne(
            $connection->select()->from($this->getTable(), 'items_hash')->where('quote_id = ?', $quoteId)
        );

        return $hash === false ? null : (string)$hash;
    }

    /**
     * Record the cart as sent; a changed cart replaces the previous record of the quote
     *
     * @param int $quoteId
     * @param string $email
     * @param string $itemsHash
     * @param string $sentAt GMT date-time
     * @return void
     */
    public function markSent(int $quoteId, string $email, string $itemsHash, string $sentAt): void
    {
        $this->getConnection()->insertOnDuplicate(
            $this->getTable(),
            [
                'quote_id' => $quoteId,
                'email' => $email,
                'items_hash' => $itemsHash,
                'sent_at' => $sentAt,
                'processed_at' => $sentAt,
                'removed_at' => null,
            ],
            ['email', 'items_hash', 'sent_at', 'processed_at', 'removed_at']
        );
    }

    /**
     * Record that the cart was checked and is unchanged since it was sent (e.g. the cart page was only viewed)
     *
     * @param int $quoteId
     * @param string $processedAt GMT date-time
     * @return void
     */
    public function markProcessed(int $quoteId, string $processedAt): void
    {
        $this->getConnection()->update(
            $this->getTable(),
            ['processed_at' => $processedAt],
            ['quote_id = ?' => $quoteId]
        );
    }

    /**
     * Whether a cart of this email was sent and not yet removed from the abandoned cart mailing list
     *
     * @param string $email
     * @return bool
     */
    public function hasActive(string $email): bool
    {
        $connection = $this->getConnection();

        return (bool)$connection->fetchOne(
            $connection->select()
                ->from($this->getTable(), 'entity_id')
                ->where('email = ?', $email)
                ->where('removed_at IS NULL')
                ->limit(1)
        );
    }

    /**
     * Mark every sent cart of this email as removed from the abandoned cart mailing list
     *
     * @param string $email
     * @param string $removedAt GMT date-time
     * @return void
     */
    public function markRemoved(string $email, string $removedAt): void
    {
        $this->getConnection()->update(
            $this->getTable(),
            ['removed_at' => $removedAt],
            ['email = ?' => $email, 'removed_at IS NULL']
        );
    }

    /**
     * Checkout database connection, which holds the abandoned cart table
     *
     * @return AdapterInterface
     */
    private function getConnection(): AdapterInterface
    {
        return $this->resource->getConnection('checkout');
    }

    /**
     * Full name of the module's abandoned cart table
     *
     * @return string
     */
    private function getTable(): string
    {
        return $this->resource->getTableName(self::TABLE, 'checkout');
    }
}
