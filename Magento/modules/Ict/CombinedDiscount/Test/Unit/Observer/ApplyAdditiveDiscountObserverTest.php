<?php

declare(strict_types=1);

namespace Ict\CombinedDiscount\Test\Unit\Observer;

use Magento\Framework\DataObjectFactory;
use Magento\Framework\Event;
use Magento\Framework\Event\Observer;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Quote\Api\Data\ShippingAssignmentInterface;
use Magento\Quote\Model\Quote;
use Magento\Quote\Model\Quote\Address\Total;
use Magento\Quote\Model\Quote\Item;
use Magento\SalesRule\Model\Coupon;
use Magento\SalesRule\Model\CouponFactory;
use Magento\SalesRule\Model\Quote\Discount;
use Magento\SalesRule\Model\ResourceModel\Coupon as CouponResource;
use Magento\SalesRule\Model\ResourceModel\Coupon\UsageFactory;
use Magento\SalesRule\Model\Rule;
use Magento\SalesRule\Model\Rule\Action\Discount\ByFixed;
use Magento\SalesRule\Model\Rule\Action\Discount\ByPercent;
use Magento\SalesRule\Model\Rule\Action\Discount\Data;
use Magento\SalesRule\Model\Rule\Action\Discount\DataFactory;
use Magento\SalesRule\Model\Rule\CustomerFactory;
use Magento\SalesRule\Model\Utility;
use Magento\SalesRule\Model\Validator;
use Magento\Store\Model\Store;
use PHPUnit\Framework\TestCase;
use Ict\CombinedDiscount\Model\AdditiveDiscountState;
use Ict\CombinedDiscount\Model\Config;
use Ict\CombinedDiscount\Model\Rule\AppliedCouponRuleResolver;
use Ict\CombinedDiscount\Model\Rule\FixedOrStaffelRuleIdentifier;
use Ict\CombinedDiscount\Model\Rule\RuleRoleClassifier;
use Ict\CombinedDiscount\Observer\ApplyAdditiveDiscountObserver;
use Ict\CombinedDiscount\Plugin\ResetAdditiveDiscountStatePlugin;

/**
 * Runs the real Magento 2.4.6 ByPercent/ByFixed calculators and Utility rounding/capping
 * in the same order as Discount::collect() + RulesApplier::getDiscountData(),
 * with the observer called where "salesrule_validator_process" is dispatched.
 */
class ApplyAdditiveDiscountObserverTest extends TestCase
{
    private const COUPON_RULES = ['SAVE20' => 10, 'SAVE15' => 11, 'FIXEDCOUPON' => 12];

    /**
     * @var float Store currency per 1 base currency.
     */
    private $rate = 1.0;

    /**
     * @var bool Value of "combined_discount/general/enabled".
     */
    private $enabled = true;

    /**
     * @var Quote
     */
    private $quote;

    /**
     * @var ByPercent
     */
    private $byPercent;

    /**
     * @var ByFixed
     */
    private $byFixed;

    /**
     * @var Utility
     */
    private $utility;

    /**
     * @var ApplyAdditiveDiscountObserver
     */
    private $observer;

    /**
     * @var ResetAdditiveDiscountStatePlugin
     */
    private $resetPlugin;

    protected function setUp(): void
    {
        $priceCurrency = $this->createMock(PriceCurrencyInterface::class);
        $priceCurrency->method('round')->willReturnCallback(static function ($amount) {
            return round((float) $amount, 2);
        });
        $priceCurrency->method('convert')->willReturnCallback(function ($amount) {
            return $amount * $this->rate;
        });

        $validator = $this->createMock(Validator::class);
        $validator->method('getItemPrice')->willReturnCallback(static function ($item) {
            return $item->getDiscountCalculationPrice();
        });
        $validator->method('getItemBasePrice')->willReturnCallback(static function ($item) {
            return $item->getBaseDiscountCalculationPrice();
        });
        $validator->method('getItemOriginalPrice')->willReturnCallback(static function ($item) {
            return $item->getOriginalPrice();
        });
        $validator->method('getItemBaseOriginalPrice')->willReturnCallback(static function ($item) {
            return $item->getBaseOriginalPrice();
        });

        $dataFactory = $this->createMock(DataFactory::class);
        $dataFactory->method('create')->willReturnCallback(static function () {
            return new Data();
        });

        $this->byPercent = new ByPercent($validator, $dataFactory, $priceCurrency);
        $this->byFixed = new ByFixed($validator, $dataFactory, $priceCurrency);
        $this->utility = new Utility(
            $this->createMock(UsageFactory::class),
            $this->createMock(CouponFactory::class),
            $this->createMock(CustomerFactory::class),
            $this->createMock(DataObjectFactory::class),
            $priceCurrency
        );

        $couponFactory = $this->createMock(CouponFactory::class);
        $couponFactory->method('create')->willReturnCallback(function () {
            return $this->getMockBuilder(Coupon::class)->disableOriginalConstructor()->onlyMethods([])->getMock();
        });
        $couponResource = $this->createMock(CouponResource::class);
        $couponResource->method('load')->willReturnCallback(static function ($coupon, $code) use ($couponResource) {
            $coupon->setData('rule_id', self::COUPON_RULES[$code] ?? null);
            return $couponResource;
        });

        $state = new AdditiveDiscountState();
        $classifier = new RuleRoleClassifier(
            new FixedOrStaffelRuleIdentifier(['fixed', 'staffel']),
            new AppliedCouponRuleResolver($couponFactory, $couponResource)
        );
        $config = $this->createMock(Config::class);
        $config->method('isEnabled')->willReturnCallback(function () {
            return $this->enabled;
        });
        $this->observer = new ApplyAdditiveDiscountObserver($classifier, $state, $validator, $config);
        $this->resetPlugin = new ResetAdditiveDiscountStatePlugin($state);

        $store = $this->createMock(Store::class);
        $this->quote = $this->getMockBuilder(Quote::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['getStore'])
            ->getMock();
        $this->quote->method('getStore')->willReturn($store);
        $this->quote->setData('store_id', 1);
    }

    public function testStaffelPlusPercentCouponIsAdditive(): void
    {
        $item = $this->item(100.0);
        $this->collect([$item], [$this->staffel2(), $this->coupon20()], 'SAVE20');

        $this->assertDiscount(22.0, $item);
    }

    public function testFixedPercentPlusPercentCouponIsAdditive(): void
    {
        $item = $this->item(100.0);
        $this->collect([$item], [$this->rule(2, 'FIXED 10', 10.0), $this->coupon20()], 'SAVE20');

        $this->assertDiscount(30.0, $item);
    }

    public function testSepaVariantIsRecognised(): void
    {
        $item = $this->item(100.0);
        $this->collect([$item], [$this->rule(2, 'FIXED 10 SEPA', 10.0), $this->coupon20()], 'SAVE20');

        $this->assertDiscount(30.0, $item);
    }

    public function testDisabledConfigKeepsMagentoBehaviour(): void
    {
        $this->enabled = false;
        $item = $this->item(100.0);
        $this->collect([$item], [$this->staffel2(), $this->coupon20()], 'SAVE20');

        // 2 + (100 - 2) * 20%
        $this->assertDiscount(21.6, $item);
    }

    public function testDisabledConfigKeepsMagentoBehaviourForFixed(): void
    {
        $this->enabled = false;
        $item = $this->item(100.0);
        $this->collect([$item], [$this->rule(2, 'FIXED 10', 10.0), $this->coupon20()], 'SAVE20');

        // 10 + (100 - 10) * 20%
        $this->assertDiscount(28.0, $item);
    }

    public function testStaffelOnlyIsUnchanged(): void
    {
        $item = $this->item(100.0);
        $this->collect([$item], [$this->staffel2()], null);

        $this->assertDiscount(2.0, $item);
    }

    public function testFixedPercentOnlyIsUnchanged(): void
    {
        $item = $this->item(100.0);
        $this->collect([$item], [$this->rule(2, 'FIXED 10', 10.0)], null);

        $this->assertDiscount(10.0, $item);
    }

    public function testCouponOnlyIsUnchanged(): void
    {
        $item = $this->item(100.0);
        $this->collect([$item], [$this->coupon20()], 'SAVE20');

        $this->assertDiscount(20.0, $item);
    }

    public function testFixedAmountRulePlusCouponKeepsMagentoBehaviour(): void
    {
        $item = $this->item(100.0);
        $fixedAmount = $this->rule(2, 'FIXED €10', 10.0, ['simple_action' => Rule::BY_FIXED_ACTION]);
        $this->collect([$item], [$fixedAmount, $this->coupon20()], 'SAVE20');

        // 10 + (100 - 10) * 20%
        $this->assertDiscount(28.0, $item);
    }

    public function testFixedAmountCouponPlusStaffelKeepsMagentoBehaviour(): void
    {
        $item = $this->item(100.0);
        $coupon = $this->rule(12, 'FIXED coupon', 10.0, [
            'simple_action' => Rule::BY_FIXED_ACTION,
            'coupon_type' => Rule::COUPON_TYPE_SPECIFIC,
        ]);
        $this->collect([$item], [$this->staffel2(), $coupon], 'FIXEDCOUPON');

        $this->assertDiscount(12.0, $item);
    }

    public function testNormalPercentRulePlusCouponKeepsMagentoBehaviour(): void
    {
        $item = $this->item(100.0);
        $this->collect([$item], [$this->rule(3, 'Summer sale 2%', 2.0), $this->coupon20()], 'SAVE20');

        // 2 + (100 - 2) * 20%
        $this->assertDiscount(21.6, $item);
    }

    public function testMultipleQuantities(): void
    {
        $item = $this->item(100.0, 5.0);
        $this->collect([$item], [$this->staffel2(), $this->coupon20()], 'SAVE20');

        $this->assertDiscount(110.0, $item);
    }

    public function testStaffelOnlyAppliesToEligibleProduct(): void
    {
        $productA = $this->item(100.0, 1.0, 'A');
        $productB = $this->item(100.0, 1.0, 'B');
        $staffelForA = $this->rule(1, 'Staffelkorting 2%', 2.0, ['test_skus' => ['A']]);

        $this->collect([$productA, $productB], [$staffelForA, $this->coupon20()], 'SAVE20');

        $this->assertDiscount(22.0, $productA);
        $this->assertDiscount(20.0, $productB);
    }

    public function testCouponRemovalFallsBackToStaffelOnly(): void
    {
        $item = $this->item(100.0);
        $rules = [$this->staffel2(), $this->coupon20()];

        $this->collect([$item], $rules, 'SAVE20');
        $this->assertDiscount(22.0, $item);

        $this->collect([$item], [$this->staffel2()], null);
        $this->assertDiscount(2.0, $item);
    }

    public function testCouponReplacement(): void
    {
        $item = $this->item(100.0);

        $this->collect([$item], [$this->staffel2(), $this->coupon20()], 'SAVE20');
        $this->assertDiscount(22.0, $item);

        $coupon15 = $this->rule(11, 'Coupon 15%', 15.0, ['coupon_type' => Rule::COUPON_TYPE_SPECIFIC]);
        $this->collect([$item], [$this->staffel2(), $coupon15], 'SAVE15');
        $this->assertDiscount(17.0, $item);
    }

    public function testRepeatedTotalsCollectionIsIdempotent(): void
    {
        $item = $this->item(100.0);
        $rules = [$this->staffel2(), $this->coupon20()];

        for ($pass = 1; $pass <= 3; $pass++) {
            $this->collect([$item], $rules, 'SAVE20');
            $this->assertDiscount(22.0, $item, "pass $pass");
        }
        // Magento never clears item applied_rule_ids between passes; the pairing must not depend on it.
        $this->assertSame('1,10', $item->getAppliedRuleIds());
    }

    public function testBaseCurrencyIsKeptConsistent(): void
    {
        $this->rate = 2.0;
        $item = $this->item(200.0, 1.0, 'A', 100.0);
        $this->collect([$item], [$this->staffel2(), $this->coupon20()], 'SAVE20');

        $this->assertSame(44.0, (float) $item->getDiscountAmount());
        $this->assertSame(22.0, (float) $item->getBaseDiscountAmount());
    }

    public function testCouponProcessedBeforeStaffelGivesSameResult(): void
    {
        $item = $this->item(100.0);
        $this->collect([$item], [$this->coupon20(), $this->staffel2()], 'SAVE20');

        $this->assertDiscount(22.0, $item);
    }

    public function testDiscardSubsequentRulesIsRespected(): void
    {
        $item = $this->item(100.0);
        $staffel = $this->rule(1, 'Staffelkorting 2%', 2.0, ['stop_rules_processing' => 1]);
        $this->collect([$item], [$staffel, $this->coupon20()], 'SAVE20');

        $this->assertDiscount(2.0, $item);
    }

    public function testInterveningOtherRuleKeepsMagentoBehaviour(): void
    {
        $item = $this->item(100.0);
        $other = $this->rule(3, 'Summer sale 5%', 5.0);
        $this->collect([$item], [$this->staffel2(), $other, $this->coupon20()], 'SAVE20');

        // 2 + 4.90 + (100 - 6.90) * 20%
        $this->assertDiscount(25.52, $item);
    }

    public function testTwoFixedOrStaffelRulesKeepMagentoBehaviour(): void
    {
        $item = $this->item(100.0);
        $this->collect([$item], [$this->rule(2, 'FIXED 10', 10.0), $this->staffel2(), $this->coupon20()], 'SAVE20');

        // 10 + 1.80 + (100 - 11.80) * 20%
        $this->assertDiscount(29.44, $item);
    }

    public function testZeroPercentGeenStaffelRuleIsIgnored(): void
    {
        $item = $this->item(100.0);
        $geenStaffel = $this->rule(4, 'Geen Staffel', 0.0);
        $this->collect([$item], [$geenStaffel, $this->rule(2, 'FIXED 10', 10.0), $this->coupon20()], 'SAVE20');

        $this->assertDiscount(30.0, $item);
    }

    public function testCouponMaximumQuantityIsRespected(): void
    {
        $item = $this->item(100.0, 5.0);
        $coupon = $this->rule(10, 'Coupon 20%', 20.0, [
            'coupon_type' => Rule::COUPON_TYPE_SPECIFIC,
            'discount_qty' => 2,
        ]);
        $this->collect([$item], [$this->staffel2(), $coupon], 'SAVE20');

        // 5 x 100 x 2% + 2 x 100 x 20%
        $this->assertDiscount(50.0, $item);
    }

    public function testTicketExampleStaffel(): void
    {
        $item = $this->item(569.25);
        $this->collect([$item], [$this->staffel2(), $this->coupon20()], 'SAVE20');

        // 11.39 (2%, rounded) + 113.85 (20%)
        $this->assertDiscount(125.24, $item);
    }

    public function testTicketExampleFixed(): void
    {
        $item = $this->item(569.25);
        $this->collect([$item], [$this->rule(2, 'FIXED 10', 10.0), $this->coupon20()], 'SAVE20');

        // 56.93 (10%, rounded) + 113.85 (20%)
        $this->assertDiscount(170.78, $item);
    }

    /**
     * Mirrors Discount::collect() and RulesApplier::getDiscountData() of Magento 2.4.6.
     *
     * @param Item[] $items
     * @param Rule[] $rules
     * @param string|null $couponCode
     */
    private function collect(array $items, array $rules, ?string $couponCode): void
    {
        $this->quote->setData('coupon_code', $couponCode);
        $this->resetPlugin->beforeCollect(
            $this->createMock(Discount::class),
            $this->quote,
            $this->createMock(ShippingAssignmentInterface::class),
            $this->createMock(Total::class)
        );
        $this->utility->resetRoundingDeltas();

        foreach ($items as $item) {
            $item->setDiscountAmount(0);
            $item->setBaseDiscountAmount(0);
            $item->setDiscountPercent(0);
        }

        foreach ($rules as $rule) {
            $applied = false;
            foreach ($items as $item) {
                $skus = $rule->getData('test_skus');
                if ($skus !== null && !in_array($item->getSku(), $skus, true)) {
                    continue;
                }

                $calculator = $rule->getSimpleAction() === Rule::BY_FIXED_ACTION ? $this->byFixed : $this->byPercent;
                $qty = $calculator->fixQuantity($this->utility->getItemQty($item, $rule), $rule);
                $data = $calculator->calculate($rule, $item, $qty);

                $this->observer->execute(new Observer(['event' => new Event([
                    'rule' => $rule,
                    'item' => $item,
                    'address' => null,
                    'quote' => $this->quote,
                    'qty' => $qty,
                    'result' => $data,
                ])]));

                $this->utility->deltaRoundingFix($data, $item);
                $this->utility->minFix($data, $item, $qty);

                $item->setDiscountAmount($data->getAmount());
                $item->setBaseDiscountAmount($data->getBaseAmount());
                $item->setAppliedRuleIds($this->utility->mergeIds($item->getAppliedRuleIds(), [$rule->getRuleId()]));
                $applied = true;
            }

            if ($applied && $rule->getStopRulesProcessing()) {
                break;
            }
        }
    }

    private function item(float $price, float $qty = 1.0, string $sku = 'A', ?float $basePrice = null): Item
    {
        $basePrice = $basePrice ?? $price;
        $item = $this->getMockBuilder(Item::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['getQuote'])
            ->getMock();
        $item->method('getQuote')->willReturn($this->quote);
        $item->addData([
            'sku' => $sku,
            'qty' => $qty,
            'calculation_price' => $price,
            'base_calculation_price' => $basePrice,
            'discount_calculation_price' => $price,
            'base_discount_calculation_price' => $basePrice,
            'original_price' => $price,
            'base_original_price' => $basePrice,
            'row_total' => $price * $qty,
            'base_row_total' => $basePrice * $qty,
            'row_total_incl_tax' => $price * $qty,
            'base_row_total_incl_tax' => $basePrice * $qty,
        ]);

        return $item;
    }

    private function staffel2(): Rule
    {
        return $this->rule(1, 'Staffelkorting 2%', 2.0);
    }

    private function coupon20(): Rule
    {
        return $this->rule(10, 'Coupon 20%', 20.0, ['coupon_type' => Rule::COUPON_TYPE_SPECIFIC]);
    }

    private function rule(int $id, string $name, float $amount, array $data = []): Rule
    {
        $rule = $this->getMockBuilder(Rule::class)->disableOriginalConstructor()->onlyMethods([])->getMock();
        $rule->setData($data + [
            'rule_id' => $id,
            'name' => $name,
            'simple_action' => Rule::BY_PERCENT_ACTION,
            'discount_amount' => $amount,
            'coupon_type' => Rule::COUPON_TYPE_NO_COUPON,
            'discount_qty' => 0,
            'discount_step' => 0,
            'stop_rules_processing' => 0,
        ]);

        return $rule;
    }

    private function assertDiscount(float $expected, Item $item, string $message = ''): void
    {
        $this->assertSame($expected, round((float) $item->getDiscountAmount(), 2), $message);
        $this->assertSame($expected, round((float) $item->getBaseDiscountAmount(), 2), $message);
    }
}
