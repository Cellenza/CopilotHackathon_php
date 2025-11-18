<?php

namespace Banking_Kata;

class BankingTransactionDTO
{
    private \DateTime $date;
    private int $amount;
    private int $balance;

    public function __construct(\DateTime $date, int $amount, int $balance)
    {
        $this->date = $date;
        $this->amount = $amount;
        $this->balance = $balance;
    }

    public function getDate(): \DateTime
    {
        return $this->date;
    }

    public function getAmount(): int
    {
        return $this->amount;
    }

    public function getBalance(): int
    {
        return $this->balance;
    }
}
