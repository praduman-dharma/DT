<?php

declare(strict_types=1);

namespace Ict\CombinedDiscount\Test\Unit\Model\Rule;

use Magento\SalesRule\Model\Rule;
use PHPUnit\Framework\TestCase;
use Ict\CombinedDiscount\Model\Rule\AppliedCouponRuleResolver;
use Ict\CombinedDiscount\Model\Rule\FixedOrStaffelRuleIdentifier;
use Ict\CombinedDiscount\Model\Rule\RuleRoleClassifier;

class RuleRoleClassifierTest extends TestCase
{
    /**
     * @var RuleRoleClassifier
     */
    private $classifier;

    protected function setUp(): void
    {
        $resolver = $this->createMock(AppliedCouponRuleResolver::class);
        $resolver->method('getRuleId')->willReturnCallback(static function ($code) {
            return $code === 'SAVE20' ? 10 : null;
        });

        $this->classifier = new RuleRoleClassifier(new FixedOrStaffelRuleIdentifier(['fixed', 'staffel']), $resolver);
    }

    public function testStaffelPercentRule(): void
    {
        $rule = $this->rule(1, 'Staffelkorting 2%');
        $this->assertSame(RuleRoleClassifier::ROLE_FIXED_OR_STAFFEL, $this->classifier->classify($rule, 'SAVE20'));
    }

    public function testFixedPercentRule(): void
    {
        $rule = $this->rule(2, 'FIXED 10', 10.0);
        $this->assertSame(RuleRoleClassifier::ROLE_FIXED_OR_STAFFEL, $this->classifier->classify($rule, null));
    }

    public function testRuleOfAppliedCouponIsCoupon(): void
    {
        $rule = $this->rule(10, 'Coupon 20%', 20.0, Rule::COUPON_TYPE_SPECIFIC);
        $this->assertSame(RuleRoleClassifier::ROLE_COUPON, $this->classifier->classify($rule, 'SAVE20'));
    }

    public function testCouponRuleNamedFixedIsStillCoupon(): void
    {
        $rule = $this->rule(10, 'FIXED coupon 20%', 20.0, Rule::COUPON_TYPE_SPECIFIC);
        $this->assertSame(RuleRoleClassifier::ROLE_COUPON, $this->classifier->classify($rule, 'SAVE20'));
    }

    public function testCouponRuleNotBehindAppliedCodeIsIgnored(): void
    {
        $rule = $this->rule(11, 'Other coupon 15%', 15.0, Rule::COUPON_TYPE_SPECIFIC);
        $this->assertNull($this->classifier->classify($rule, 'SAVE20'));
    }

    public function testNormalPercentRuleIsIgnored(): void
    {
        $this->assertNull($this->classifier->classify($this->rule(3, 'Summer sale 2%'), 'SAVE20'));
    }

    public function testFixedAmountActionIsIgnored(): void
    {
        $rule = $this->rule(2, 'FIXED 10', 10.0, Rule::COUPON_TYPE_NO_COUPON, Rule::BY_FIXED_ACTION);
        $this->assertNull($this->classifier->classify($rule, 'SAVE20'));
    }

    public function testFixedAmountCouponIsIgnored(): void
    {
        $rule = $this->rule(10, 'Coupon €10', 10.0, Rule::COUPON_TYPE_SPECIFIC, Rule::BY_FIXED_ACTION);
        $this->assertNull($this->classifier->classify($rule, 'SAVE20'));
    }

    public function testBuyXGetYIsIgnored(): void
    {
        $rule = $this->rule(2, 'Staffel buy 2 get 1', 1.0, Rule::COUPON_TYPE_NO_COUPON, Rule::BUY_X_GET_Y_ACTION);
        $this->assertNull($this->classifier->classify($rule, 'SAVE20'));
    }

    public function testZeroPercentRuleIsIgnored(): void
    {
        $this->assertNull($this->classifier->classify($this->rule(4, 'Geen Staffel', 0.0), 'SAVE20'));
    }

    private function rule(
        int $id,
        string $name,
        float $amount = 2.0,
        int $couponType = Rule::COUPON_TYPE_NO_COUPON,
        string $action = Rule::BY_PERCENT_ACTION
    ): Rule {
        $rule = $this->getMockBuilder(Rule::class)->disableOriginalConstructor()->onlyMethods([])->getMock();
        $rule->setData([
            'rule_id' => $id,
            'name' => $name,
            'discount_amount' => $amount,
            'coupon_type' => $couponType,
            'simple_action' => $action,
        ]);

        return $rule;
    }
}
