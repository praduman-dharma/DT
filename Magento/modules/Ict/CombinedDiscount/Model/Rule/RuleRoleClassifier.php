<?php

declare(strict_types=1);

namespace Ict\CombinedDiscount\Model\Rule;

use Magento\SalesRule\Model\Rule;

/**
 * Decides which side of the additive pair a rule is on: the FIXED/Staffel
 * discount, the applied coupon, or neither (null).
 *
 * Only real percentage rules ("by_percent") with a percentage above 0 take part.
 */
class RuleRoleClassifier
{
    public const ROLE_FIXED_OR_STAFFEL = 'fixed_or_staffel';
    public const ROLE_COUPON = 'coupon';

    /**
     * @var FixedOrStaffelRuleIdentifier
     */
    private $fixedOrStaffelRuleIdentifier;

    /**
     * @var AppliedCouponRuleResolver
     */
    private $appliedCouponRuleResolver;

    /**
     * @param FixedOrStaffelRuleIdentifier $fixedOrStaffelRuleIdentifier
     * @param AppliedCouponRuleResolver $appliedCouponRuleResolver
     */
    public function __construct(
        FixedOrStaffelRuleIdentifier $fixedOrStaffelRuleIdentifier,
        AppliedCouponRuleResolver $appliedCouponRuleResolver
    ) {
        $this->fixedOrStaffelRuleIdentifier = $fixedOrStaffelRuleIdentifier;
        $this->appliedCouponRuleResolver = $appliedCouponRuleResolver;
    }

    /**
     * @param Rule $rule
     * @param string|null $appliedCouponCode
     * @return string|null
     */
    public function classify(Rule $rule, ?string $appliedCouponCode): ?string
    {
        if ($rule->getSimpleAction() !== Rule::BY_PERCENT_ACTION || (float) $rule->getDiscountAmount() <= 0) {
            return null;
        }

        $couponRuleId = $this->appliedCouponRuleResolver->getRuleId($appliedCouponCode);
        if ($couponRuleId !== null && $couponRuleId === (int) $rule->getRuleId()) {
            return self::ROLE_COUPON;
        }

        if ((int) $rule->getCouponType() === Rule::COUPON_TYPE_NO_COUPON
            && $this->fixedOrStaffelRuleIdentifier->isFixedOrStaffelRule($rule)
        ) {
            return self::ROLE_FIXED_OR_STAFFEL;
        }

        return null;
    }
}
