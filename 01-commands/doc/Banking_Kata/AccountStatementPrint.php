<?php

namespace Banking_Kata;

class AccountStatementPrint
{
    public static function printStatement(array $transactionList): string
    {
        // Initialize the printed statement with the header
        $printedStatement = "Date Amount Balance\n";

        // Iterate over each transaction in the list
        foreach ($transactionList as $transaction) {
            // Format each transaction's details and append to the printed statement
            $printedStatement .= $transaction->getDate()->format('m/d/Y') . " " .
                ($transaction->getAmount() >= 0 ? "+" : "") . $transaction->getAmount() . " " .
                $transaction->getBalance() . "\n";
        }

        // Return the final formatted statement
        return $printedStatement;
    }
}
