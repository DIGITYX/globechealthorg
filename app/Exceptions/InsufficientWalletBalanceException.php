<?php

namespace App\Exceptions;

use Exception;

class InsufficientWalletBalanceException extends Exception
{
    protected $instituteId;
    protected $required;
    protected $available;

    public function __construct(int $instituteId, float $required, float $available, string $message = "")
    {
        $this->instituteId = $instituteId;
        $this->required = $required;
        $this->available = $available;

        if (empty($message)) {
            $message = "Insufficient wallet balance. Required: {$required}, Available: {$available}";
        }

        parent::__construct($message, 422);
    }

    public function getInstituteId(): int
    {
        return $this->instituteId;
    }

    public function getRequired(): float
    {
        return $this->required;
    }

    public function getAvailable(): float
    {
        return $this->available;
    }
}
