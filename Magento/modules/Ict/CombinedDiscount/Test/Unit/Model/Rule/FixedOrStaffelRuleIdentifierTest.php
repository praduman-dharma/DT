<?php

declare(strict_types=1);

namespace Ict\CombinedDiscount\Test\Unit\Model\Rule;

use Magento\SalesRule\Model\Rule;
use PHPUnit\Framework\TestCase;
use Ict\CombinedDiscount\Model\Rule\FixedOrStaffelRuleIdentifier;

class FixedOrStaffelRuleIdentifierTest extends TestCase
{
    /**
     * @var FixedOrStaffelRuleIdentifier
     */
    private $identifier;

    protected function setUp(): void
    {
        $this->identifier = new FixedOrStaffelRuleIdentifier(['fixed', 'staffel']);
    }

    /**
     * @dataProvider matchingNames
     */
    public function testRecognisesFixedAndStaffelRules(string $name): void
    {
        $this->assertTrue($this->identifier->isFixedOrStaffelRule($this->rule($name)));
    }

    public static function matchingNames(): array
    {
        return [
            ['FIXED 2'],
            ['FIXED 10 SEPA'],
            ['fixed 12'],
            ['Geen Staffel'],
            ['Geen Staffel SEPA'],
            ['Staffelkorting 2%'],
            ['Staffelkorting 10% SEPA'],
        ];
    }

    /**
     * @dataProvider otherNames
     */
    public function testIgnoresOtherRules(string $name): void
    {
        $this->assertFalse($this->identifier->isFixedOrStaffelRule($this->rule($name)));
    }

    public static function otherNames(): array
    {
        return [
            ['Summer sale 20%'],
            ['Prefixed promo'],
            ['Unfixed price'],
            [''],
        ];
    }

    private function rule(string $name): Rule
    {
        $rule = $this->getMockBuilder(Rule::class)->disableOriginalConstructor()->onlyMethods([])->getMock();
        $rule->setData('name', $name);

        return $rule;
    }
}
