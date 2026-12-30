<?php

declare(strict_types=1);

namespace Ict\CombinedDiscount\Plugin;

use Magento\Quote\Api\Data\ShippingAssignmentInterface;
use Magento\Quote\Model\Quote;
use Magento\Quote\Model\Quote\Address\Total;
use Magento\SalesRule\Model\Quote\Discount;
use Ict\CombinedDiscount\Model\AdditiveDiscountState;

/**
 * Clears the pairing state whenever Magento recollects the discount total.
 */
class ResetAdditiveDiscountStatePlugin
{
    /**
     * @var AdditiveDiscountState
     */
    private $state;

    /**
     * @param AdditiveDiscountState $state
     */
    public function __construct(AdditiveDiscountState $state)
    {
        $this->state = $state;
    }

    /**
     * @param Discount $subject
     * @param Quote $quote
     * @param ShippingAssignmentInterface $shippingAssignment
     * @param Total $total
     * @return void
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function beforeCollect(
        Discount $subject,
        Quote $quote,
        ShippingAssignmentInterface $shippingAssignment,
        Total $total
    ): void {
        $this->state->reset();
    }
}
