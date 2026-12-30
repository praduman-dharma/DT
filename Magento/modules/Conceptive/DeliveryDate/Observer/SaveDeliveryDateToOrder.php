<?php

namespace Conceptive\DeliveryDate\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * Copy the delivery date from the quote to the order before the order is saved
 */
class SaveDeliveryDateToOrder implements ObserverInterface
{
    public function execute(Observer $observer)
    {
        $quote = $observer->getEvent()->getQuote();
        $order = $observer->getEvent()->getOrder();

        $order->setDeliveryDate($quote->getDeliveryDate());
    }
}
