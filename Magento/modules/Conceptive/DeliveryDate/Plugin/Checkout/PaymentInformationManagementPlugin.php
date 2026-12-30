<?php

namespace Conceptive\DeliveryDate\Plugin\Checkout;

/**
 * One page checkout processing model
 */
class PaymentInformationManagementPlugin
{

    protected $orderRepository;

    public function __construct(
        \Magento\Sales\Api\OrderRepositoryInterface $orderRepository
    ) {
        $this->orderRepository = $orderRepository;
    }


    public function aroundSavePaymentInformationAndPlaceOrder(
        \Magento\Checkout\Model\PaymentInformationManagement $subject,
        \Closure $proceed,
        $cartId,
        \Magento\Quote\Api\Data\PaymentInterface $paymentMethod,
        ?\Magento\Quote\Api\Data\AddressInterface $billingAddress = null
    ) {
        $result = $proceed($cartId, $paymentMethod, $billingAddress);

        if ($result) {

            $extensionAttributes = $paymentMethod->getExtensionAttributes();
            $comment = $extensionAttributes ? trim((string) $extensionAttributes->getComment()) : '';

            if ($comment !== '') {
                // $result is the ID of the order that was just placed
                $order = $this->orderRepository->get($result);
                $order->addCommentToStatusHistory($comment);
                $order->setCustomerNote($comment);
                $this->orderRepository->save($order);
            }
        }

        return $result;
    }
}
