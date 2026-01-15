<?php
declare(strict_types=1);

class Account {
    public string $number;
    public string $type;
    public float $balance;

    public function __construct(string $number, string $type, float $balance) {
        $this->number = $number;
        $this->type = $type;
        $this->balance = $balance;
    }

    public function deposit(float $amount): float {
        $this->balance += $amount;
        return $this->balance;
    }

    public function withdraw(float $amount): float {
        $this->balance -= $amount;
        return $this->balance;
    }

    public function getBalance(): float {
        return $this->balance;
    }
}
