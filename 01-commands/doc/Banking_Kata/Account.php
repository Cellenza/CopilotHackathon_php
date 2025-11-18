<?php

namespace Banking_Kata;

/**
 * The 'Account' class represents a bank account with capabilities to track balance and transactions.
 */
class Account
{
    private int $balance = 0;
    private array $statement = [];

    public function __construct()
    {
        $this->statement = [];
    }

    public function getBalance(): int
    {
        return $this->balance;
    }

    public function getStatement(): array
    {
        return $this->statement;
    }

    public function deposit(int $depositAmount): void
    {
        $this->balance += $depositAmount;
        $this->statement[] = new BankingTransactionDTO(new \DateTime('today'), $depositAmount, $this->balance);
    }

    public function withdraw(int $withdrawAmount): void
    {
        $this->balance -= $withdrawAmount;
        $this->statement[] = new BankingTransactionDTO(new \DateTime('today'), -$withdrawAmount, $this->balance);
    }
}
