<?php

declare(strict_types=1);

namespace Ict\CombinedDiscount\Model;

use Magento\Quote\Model\Quote\Item\AbstractItem;

/**
 * Per item, remembers which role already discounted it in the current totals pass.
 *
 * Reset at the start of every Discount::collect() so repeated totals collection
 * starts from a clean state.
 */
class AdditiveDiscountState
{
    private const BLOCKED = 'blocked';

    /**
     * @var array<int, string>
     */
    private $stateByItem = [];

    /**
     * @return void
     */
    public function reset(): void
    {
        $this->stateByItem = [];
    }

    /**
     * Role of the first participating rule applied to the item, if the item is still open for pairing.
     *
     * @param AbstractItem $item
     * @return string|null
     */
    public function getOpenRole(AbstractItem $item): ?string
    {
        $state = $this->stateByItem[spl_object_id($item)] ?? null;
        return $state === self::BLOCKED ? null : $state;
    }

    /**
     * @param AbstractItem $item
     * @return bool
     */
    public function isUntouched(AbstractItem $item): bool
    {
        return !isset($this->stateByItem[spl_object_id($item)]);
    }

    /**
     * @param AbstractItem $item
     * @param string $role
     * @return void
     */
    public function open(AbstractItem $item, string $role): void
    {
        $this->stateByItem[spl_object_id($item)] = $role;
    }

    /**
     * No further additive combination for this item in this pass.
     *
     * @param AbstractItem $item
     * @return void
     */
    public function block(AbstractItem $item): void
    {
        $this->stateByItem[spl_object_id($item)] = self::BLOCKED;
    }
}
