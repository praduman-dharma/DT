<?php

declare(strict_types=1);

namespace Ict\SendPulse\Model;

/**
 * SendPulse contact payload: email (unique identifier) plus variables
 */
class Contact
{
    /**
     * @param string $email
     * @param array $variables SendPulse variable name => value
     */
    public function __construct(
        private readonly string $email,
        private readonly array $variables = []
    ) {
    }

    /**
     * Contact email, the unique identifier in SendPulse
     *
     * @return string
     */
    public function getEmail(): string
    {
        return $this->email;
    }

    /**
     * SendPulse variable name => value
     *
     * @return array
     */
    public function getVariables(): array
    {
        return $this->variables;
    }
}
