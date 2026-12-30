<?php

declare(strict_types=1);

namespace Ict\CombinedDiscount\Test\Unit\Model\Rule;

use Magento\SalesRule\Model\Coupon;
use Magento\SalesRule\Model\CouponFactory;
use Magento\SalesRule\Model\ResourceModel\Coupon as CouponResource;
use PHPUnit\Framework\TestCase;
use Ict\CombinedDiscount\Model\Rule\AppliedCouponRuleResolver;

class AppliedCouponRuleResolverTest extends TestCase
{
    /**
     * @var CouponResource|\PHPUnit\Framework\MockObject\MockObject
     */
    private $couponResource;

    /**
     * @var AppliedCouponRuleResolver
     */
    private $resolver;

    protected function setUp(): void
    {
        $couponFactory = $this->createMock(CouponFactory::class);
        $couponFactory->method('create')->willReturnCallback(function () {
            return $this->getMockBuilder(Coupon::class)->disableOriginalConstructor()->onlyMethods([])->getMock();
        });

        $this->couponResource = $this->createMock(CouponResource::class);
        $this->resolver = new AppliedCouponRuleResolver($couponFactory, $this->couponResource);
    }

    public function testResolvesRuleIdOncePerCode(): void
    {
        $this->couponResource->expects($this->once())
            ->method('load')
            ->with($this->anything(), 'SAVE20', 'code')
            ->willReturnCallback(function ($coupon) {
                $coupon->setData('rule_id', '10');
                return $this->couponResource;
            });

        $this->assertSame(10, $this->resolver->getRuleId('SAVE20'));
        $this->assertSame(10, $this->resolver->getRuleId('SAVE20'));
    }

    public function testUnknownCodeResolvesToNull(): void
    {
        $this->couponResource->method('load')->willReturn($this->couponResource);

        $this->assertNull($this->resolver->getRuleId('UNKNOWN'));
    }

    public function testNoCouponCodeDoesNotQuery(): void
    {
        $this->couponResource->expects($this->never())->method('load');

        $this->assertNull($this->resolver->getRuleId(null));
        $this->assertNull($this->resolver->getRuleId(''));
    }
}
