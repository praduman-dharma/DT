<?php

declare(strict_types=1);

namespace Ict\SendPulse\Model\Contact;

use Magento\Customer\Api\Data\CustomerInterface;

/**
 * Supplies SendPulse variables for a contact. Register implementations in etc/di.xml
 * (Ict\SendPulse\Model\ContactBuilder "variableProviders") to send additional data.
 */
interface VariableProviderInterface
{
    /**
     * Return SendPulse variable name => value; omit a variable to leave its current SendPulse value untouched
     *
     * @param string $email
     * @param CustomerInterface|null $customer Null for guest newsletter subscribers
     * @param int $storeId
     * @return array<string, string>
     */
    public function getVariables(string $email, ?CustomerInterface $customer, int $storeId): array;
}
