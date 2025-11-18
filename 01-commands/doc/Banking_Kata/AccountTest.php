<?php

namespace Banking_Kata;

use PHPUnit\Framework\TestCase;

class AccountTest extends TestCase
{
    public function testWhenADepositInMade_BankAccountInceasesByThisAmount(): void
    {
        //Arrange 
        $depositAmount = 500;
        $account = new Account();

        //Act
        $account->deposit($depositAmount);

        //Assert
        $this->assertEquals($depositAmount, $account->getBalance());
    }

    public function testWhenAWithdrawIsDone_BankAccountDecreasesByThisAmountAndStatementUpdated(): void
    {
        //Arrange 
        $account = new Account();
        $withdrawAmount = 500;

        //Act
        $account->withdraw($withdrawAmount);

        //Assert
        $this->assertEquals(-$withdrawAmount, $account->getBalance());
    }

    public function testWhenAWithdrawAfterDepositIsDone_BankAccountShouldBeUpdated(): void
    {
        //Arrange 
        $account = new Account();
        $depositAmount = 500;
        $withdrawAmount = 500;

        //Act
        $account->deposit($depositAmount);
        $account->withdraw($withdrawAmount);

        //Assert
        $this->assertEquals($depositAmount - $withdrawAmount, $account->getBalance());
    }

    public function testWhenADepositInMade_BankIsUpdatedByThisAmount(): void
    {
        //Arrange 
        $depositAmount = 500;
        $account = new Account();
        $expectedStatement = [];
        $expectedStatement[] = new BankingTransactionDTO(new \DateTime('today'), $depositAmount, $depositAmount);

        //Act
        $account->deposit($depositAmount);

        //Assert
        $this->assertEquals($expectedStatement, $account->getStatement());
    }

    public function testWhenAWithdrawIsMade_BankIsUpdatedByThisAmount(): void
    {
        //Arrange 
        $withdrawAmount = 500;
        $account = new Account();
        $expectedStatement = [];
        $expectedStatement[] = new BankingTransactionDTO(new \DateTime('today'), -$withdrawAmount, -$withdrawAmount);

        //Act
        $account->withdraw($withdrawAmount);

        //Assert
        $this->assertEquals($expectedStatement, $account->getStatement());
    }
}
