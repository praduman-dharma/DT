<?php

declare(strict_types=1);

namespace Ict\CombinedDiscount\Model\Rule;

use Magento\SalesRule\Model\Rule;

/**
 * Single place deciding whether a cart price rule is a business "FIXED" or "Staffel" rule.
 *
 * There is no rule attribute for this, so the rule name is matched against the
 * keywords configured in di.xml (case-insensitive, at the start of a word).
 */
class FixedOrStaffelRuleIdentifier
{
    /**
     * @var string[]
     */
    private $nameKeywords;

    /**
     * @param string[] $nameKeywords
     */
    public function __construct(array $nameKeywords = [])
    {
        $this->nameKeywords = array_filter(array_map('trim', $nameKeywords), 'strlen');
    }

    /**
     * @param Rule $rule
     * @return bool
     */
    public function isFixedOrStaffelRule(Rule $rule): bool
    {
        $name = (string) $rule->getName();
        if ($name === '') {
            return false;
        }

        foreach ($this->nameKeywords as $keyword) {
            if (preg_match('/(?<![\p{L}\p{N}])' . preg_quote($keyword, '/') . '/iu', $name)) {
                return true;
            }
        }

        return false;
    }
}
