<?php

declare(strict_types=1);

namespace Ict\SendPulse\Model;

use Ict\SendPulse\Model\Contact\VariableProviderInterface;
use Magento\Customer\Api\Data\CustomerInterface;

/**
 * Builds the SendPulse contact payload from the registered variable providers
 */
class ContactBuilder
{
    /**
     * @param ContactFactory $contactFactory
     * @param VariableProviderInterface[] $variableProviders
     */
    public function __construct(
        private readonly ContactFactory $contactFactory,
        private readonly array $variableProviders = []
    ) {
    }

    /**
     * Build the contact for an email, collecting variables from every provider
     *
     * @param string $email
     * @param CustomerInterface|null $customer
     * @param int $storeId
     * @param array $extraVariables Operation-specific variables, added after the provider variables
     * @return Contact
     */
    public function build(
        string $email,
        ?CustomerInterface $customer,
        int $storeId,
        array $extraVariables = []
    ): Contact {
        $variables = [];
        foreach ($this->variableProviders as $provider) {
            $variables[] = $provider->getVariables($email, $customer, $storeId);
        }
        $variables[] = $extraVariables;

        return $this->contactFactory->create([
            'email' => $this->normalizeEmail($email),
            'variables' => array_merge([], ...$variables),
        ]);
    }

    /**
     * SendPulse treats the email as the contact identifier
     *
     * @param string $email
     * @return string
     */
    public function normalizeEmail(string $email): string
    {
        return mb_strtolower(trim($email));
    }
}
