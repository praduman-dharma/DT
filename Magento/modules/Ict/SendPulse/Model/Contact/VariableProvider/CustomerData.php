<?php

declare(strict_types=1);

namespace Ict\SendPulse\Model\Contact\VariableProvider;

use Ict\SendPulse\Model\Contact\VariableProviderInterface;
use Magento\Customer\Api\Data\CustomerInterface;

/**
 * Customer full name and telephone, using the variable names of the existing SendPulse (CSV) contacts
 */
class CustomerData implements VariableProviderInterface
{
    public const VARIABLE_NAME = 'name';
    public const VARIABLE_PHONE = 'phone';

    /**
     * @inheritdoc
     */
    public function getVariables(string $email, ?CustomerInterface $customer, int $storeId): array
    {
        if ($customer === null) {
            return [];
        }

        $variables = [];
        $name = $this->getFullName($customer);
        if ($name !== '') {
            $variables[self::VARIABLE_NAME] = $name;
        }
        $phone = $this->normalizePhone($this->getTelephone($customer));
        if ($phone !== '') {
            $variables[self::VARIABLE_PHONE] = $phone;
        }

        return $variables;
    }

    /**
     * First name and last name joined with a single space
     *
     * @param CustomerInterface $customer
     * @return string
     */
    private function getFullName(CustomerInterface $customer): string
    {
        $name = trim((string)$customer->getFirstname() . ' ' . (string)$customer->getLastname());

        return (string)preg_replace('/\s+/u', ' ', $name);
    }

    /**
     * Telephone of the default billing address, falling back to the default shipping address
     *
     * @param CustomerInterface $customer
     * @return string
     */
    private function getTelephone(CustomerInterface $customer): string
    {
        $addresses = $customer->getAddresses() ?: [];
        foreach ([$customer->getDefaultBilling(), $customer->getDefaultShipping()] as $defaultId) {
            if (!$defaultId) {
                continue;
            }
            foreach ($addresses as $address) {
                if ((string)$address->getId() === (string)$defaultId && $address->getTelephone()) {
                    return (string)$address->getTelephone();
                }
            }
        }

        return '';
    }

    /**
     * Digits only, matching the stored SendPulse format (e.g. "+34 615 400 599" -> "34615400599")
     *
     * @param string $telephone
     * @return string
     */
    private function normalizePhone(string $telephone): string
    {
        return (string)preg_replace('/\D+/', '', $telephone);
    }
}
