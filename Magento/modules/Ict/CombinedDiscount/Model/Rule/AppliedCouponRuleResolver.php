<?php

declare(strict_types=1);

namespace Ict\CombinedDiscount\Model\Rule;

use Magento\SalesRule\Model\CouponFactory;
use Magento\SalesRule\Model\ResourceModel\Coupon as CouponResource;

/**
 * Resolves the cart price rule ID behind the coupon code applied to the quote.
 */
class AppliedCouponRuleResolver
{
    /**
     * @var CouponFactory
     */
    private $couponFactory;

    /**
     * @var CouponResource
     */
    private $couponResource;

    /**
     * @var array<string, int|null>
     */
    private $ruleIdsByCode = [];

    /**
     * @param CouponFactory $couponFactory
     * @param CouponResource $couponResource
     */
    public function __construct(CouponFactory $couponFactory, CouponResource $couponResource)
    {
        $this->couponFactory = $couponFactory;
        $this->couponResource = $couponResource;
    }

    /**
     * @param string|null $couponCode
     * @return int|null
     */
    public function getRuleId(?string $couponCode): ?int
    {
        $couponCode = trim((string) $couponCode);
        if ($couponCode === '') {
            return null;
        }

        if (!array_key_exists($couponCode, $this->ruleIdsByCode)) {
            $coupon = $this->couponFactory->create();
            $this->couponResource->load($coupon, $couponCode, 'code');
            $this->ruleIdsByCode[$couponCode] = $coupon->getRuleId() ? (int) $coupon->getRuleId() : null;
        }

        return $this->ruleIdsByCode[$couponCode];
    }
}
