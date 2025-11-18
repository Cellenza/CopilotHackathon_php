<?php

namespace Banking_Kata;

use PHPUnit\Framework\TestCase;

class AccountStatementPrintTest extends TestCase
{
    public function testWhenAPrintStatementIsAskedAfterTheFirstDeposit_DateAmountAndBalanceArePrinted(): void
    {
        //Arrange 
        $statement = [];
        $today = new \DateTime('today');
        $expectedOutput = "Date Amount Balance\n" .
                         $today->format('m/d/Y') . " +500 500\n";
        
        //Act
        $statement[] = new BankingTransactionDTO($today, 500, 500);

        //Assert
        $this->assertEquals($expectedOutput, AccountStatementPrint::printStatement($statement));
    }

    public function testWhenAPrintStatementIsAskedAfterADepositAndAWithdraw_DateAmoutAndBalanceArePrinted(): void
    {
        //Arrange 
        $statement = [];
        $today = new \DateTime('today');
        $expectedOutput = "Date Amount Balance\n" .
                         $today->format('m/d/Y') . " +500 500\n" .
                         $today->format('m/d/Y') . " -100 400\n";

        //Act
        $statement[] = new BankingTransactionDTO($today, 500, 500);
        $statement[] = new BankingTransactionDTO($today, -100, 400);

        //Assert
        $this->assertEquals($expectedOutput, AccountStatementPrint::printStatement($statement));
    }
}
