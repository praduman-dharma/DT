<?php

declare(strict_types=1);

namespace Ict\CombinedDiscount\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Quote\Model\Quote;
use Magento\Quote\Model\Quote\Item\AbstractItem;
use Magento\SalesRule\Model\Rule;
use Magento\SalesRule\Model\Rule\Action\Discount\Data;
use Magento\SalesRule\Model\Validator;
use Ict\CombinedDiscount\Model\AdditiveDiscountState;
use Ict\CombinedDiscount\Model\Config;
use Ict\CombinedDiscount\Model\Rule\RuleRoleClassifier;

/**
 * Makes a FIXED/Staffel percentage rule and the applied percentage coupon add up
 * (2% + 20% = 22% of the original amount) instead of compounding, to match
 * Business Central. Any other rule combination keeps Magento's own result.
 *
 * Runs on "salesrule_validator_process", i.e. once per applied rule and item,
 * before Magento's rounding (deltaRoundingFix) and capping (minFix).
 * Does nothing unless "combined_discount/general/enabled" is set for the quote's store.
 * See README.md for the full flow.
 */
class ApplyAdditiveDiscountObserver implements ObserverInterface
{
    /**
     * @var RuleRoleClassifier
     */
    private $roleClassifier;

    /**
     * @var AdditiveDiscountState
     */
    private $state;

    /**
     * @var Validator
     */
    private $validator;

    /**
     * @var Config
     */
    private $config;

    /**
     * @param RuleRoleClassifier $roleClassifier
     * @param AdditiveDiscountState $state
     * @param Validator $validator
     * @param Config $config
     */
    public function __construct(
        RuleRoleClassifier $roleClassifier,
        AdditiveDiscountState $state,
        Validator $validator,
        Config $config
    ) {
        $this->roleClassifier = $roleClassifier;
        $this->state = $state;
        $this->validator = $validator;
        $this->config = $config;
    }

    /**
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $event = $observer->getEvent();
        $rule = $event->getData('rule');
        $item = $event->getData('item');
        $result = $event->getData('result');
        if (!$rule instanceof Rule || !$item instanceof AbstractItem || !$result instanceof Data) {
            return;
        }

        $quote = $event->getData('quote') ?: $item->getQuote();
        if (!$quote instanceof Quote || !$this->config->isEnabled((int) $quote->getStoreId())) {
            return;
        }

        $couponCode = $quote->getCouponCode();
        $role = $this->roleClassifier->classify($rule, $couponCode);

        if ($role === null) {
            // Any other rule that actually discounts the item ends the pairing for it.
            if ((float) $result->getAmount() > 0 || (float) $result->getBaseAmount() > 0) {
                $this->state->block($item);
            }
            return;
        }

        if ($this->state->isUntouched($item)) {
            // First rule of the pair: nothing discounted yet, Magento's result is already correct.
            $this->state->open($item, $role);
            return;
        }

        $openRole = $this->state->getOpenRole($item);
        $this->state->block($item);
        if ($openRole === null || $openRole === $role) {
            return;
        }

        $this->applyOnOriginalAmount($result, $rule, $item, (float) $event->getData('qty'));
    }

    /**
     * Same formula as ByPercent::_calculate(), without subtracting the discount already on the item.
     *
     * Magento's minFix() adds this to the item's existing discount afterwards.
     *
     * @param Data $result
     * @param Rule $rule
     * @param AbstractItem $item
     * @param float $qty
     * @return void
     */
    private function applyOnOriginalAmount(Data $result, Rule $rule, AbstractItem $item, float $qty): void
    {
        $fraction = min(100.0, (float) $rule->getDiscountAmount()) / 100;

        $result->setAmount($qty * $this->validator->getItemPrice($item) * $fraction);
        $result->setBaseAmount($qty * $this->validator->getItemBasePrice($item) * $fraction);
        $result->setOriginalAmount($qty * $this->validator->getItemOriginalPrice($item) * $fraction);
        $result->setBaseOriginalAmount($qty * $this->validator->getItemBaseOriginalPrice($item) * $fraction);
    }
}
