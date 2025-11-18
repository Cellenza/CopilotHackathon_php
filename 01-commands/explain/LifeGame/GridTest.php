<?php

namespace LifeGame;

use PHPUnit\Framework\TestCase;

class GridTest extends TestCase
{
    /**
     * @dataProvider invalidColumnNumberProvider
     */
    public function testWhenTryingToCreateAGridWithoutColumn_ExceptionIsThrown(int $columnNumber): void
    {
        $lineNumber = 1;
        $cell = new Cell(1, 1);

        $this->expectException(\InvalidArgumentException::class);
        Grid::tryCreate($columnNumber, $lineNumber, [$cell]);
    }

    public function invalidColumnNumberProvider(): array
    {
        return [[0], [-1]];
    }

    /**
     * @dataProvider invalidLineNumberProvider
     */
    public function testWhenTryingToCreateAGridWithoutLine_ExceptionIsThrown(int $lineNumber): void
    {
        $columnNumber = 1;
        $cell = new Cell(1, 1);

        $this->expectException(\InvalidArgumentException::class);
        Grid::tryCreate($columnNumber, $lineNumber, [$cell]);
    }

    public function invalidLineNumberProvider(): array
    {
        return [[0], [-1]];
    }

    public function testWhenTryingToCreateA1x1Grid_AGridWithOneColumnAndOneLineIsCreated(): void
    {
        $columnNumber = 1;
        $lineNumber = 1;
        $cell = new Cell(1, 1);

        $grid = Grid::tryCreate($columnNumber, $lineNumber, [$cell]);

        $this->assertEquals($columnNumber, $grid->getNumberOfColumns());
        $this->assertEquals($lineNumber, $grid->getNumberOfLines());
        $this->assertFalse($grid->isEmpty());
    }

    public function testWhenACellIsAliveAndHas2or3Neighbours_ItIsAliveNextRound(): void
    {
        $columnNumber = 2;
        $lineNumber = 2;
        $cell1 = new Cell(1, 1);
        $cell2 = new Cell(1, 2);
        $cell3 = new Cell(2, 1);

        $grid = Grid::tryCreate($columnNumber, $lineNumber, [$cell1, $cell2, $cell3]);

        $gridNextState = $grid->nextState();

        $this->assertTrue($gridNextState->cellIsAliveAtThisPosition(1, 1));
        $this->assertTrue($gridNextState->cellIsAliveAtThisPosition(1, 2));
        $this->assertTrue($gridNextState->cellIsAliveAtThisPosition(2, 1));
    }

    public function testWhenACellIsAliveAndHasLessThan2Neighbours_ItIsDeadNextRound(): void
    {
        $columnNumber = 2;
        $lineNumber = 2;
        $cell1 = new Cell(1, 1);
        $cell2 = new Cell(1, 2);

        $grid = Grid::tryCreate($columnNumber, $lineNumber, [$cell1, $cell2]);

        $gridNextState = $grid->nextState();

        $this->assertFalse($gridNextState->cellIsAliveAtThisPosition(1, 1));
        $this->assertFalse($gridNextState->cellIsAliveAtThisPosition(1, 2));
        $this->assertFalse($gridNextState->cellIsAliveAtThisPosition(2, 1));
        $this->assertFalse($gridNextState->cellIsAliveAtThisPosition(2, 2));
    }

    public function testWhenACellIsAliveAndHasMoreThan3Neighbours_ItDiesFromOverpopulationNextRound(): void
    {
        $columnNumber = 2;
        $lineNumber = 3;
        $cell1 = new Cell(1, 1);
        $cell2 = new Cell(2, 1);
        $cell3 = new Cell(1, 2);
        $cell4 = new Cell(2, 2);
        $cell5 = new Cell(2, 3);

        $grid = Grid::tryCreate($columnNumber, $lineNumber, [$cell1, $cell2, $cell3, $cell4, $cell5]);

        $gridNextState = $grid->nextState();

        $this->assertTrue($gridNextState->cellIsAliveAtThisPosition($cell1->getColumnPosition(), $cell1->getLinePosition()));
        $this->assertTrue($gridNextState->cellIsAliveAtThisPosition($cell2->getColumnPosition(), $cell2->getLinePosition()));
        $this->assertFalse($gridNextState->cellIsAliveAtThisPosition($cell3->getColumnPosition(), $cell3->getLinePosition()));
        $this->assertFalse($gridNextState->cellIsAliveAtThisPosition($cell4->getColumnPosition(), $cell4->getLinePosition()));
        $this->assertTrue($gridNextState->cellIsAliveAtThisPosition($cell5->getColumnPosition(), $cell5->getLinePosition()));
    }

    public function testWhenACellIsDeadAndHas3Neighbours_ItComesAliveNextRound(): void
    {
        $columnNumber = 2;
        $lineNumber = 2;
        $cell1 = new Cell(1, 1);
        $cell2 = new Cell(2, 1);
        $cell3 = new Cell(1, 2);

        $grid = Grid::tryCreate($columnNumber, $lineNumber, [$cell1, $cell2, $cell3]);

        $gridNextState = $grid->nextState();

        $this->assertTrue($gridNextState->cellIsAliveAtThisPosition($cell1->getColumnPosition(), $cell1->getLinePosition()));
        $this->assertTrue($gridNextState->cellIsAliveAtThisPosition($cell2->getColumnPosition(), $cell2->getLinePosition()));
        $this->assertTrue($gridNextState->cellIsAliveAtThisPosition($cell3->getColumnPosition(), $cell3->getLinePosition()));
        $this->assertTrue($gridNextState->cellIsAliveAtThisPosition(2, 2));
    }

    public function testWhenACellIsAliveAndHasLessThan3Neighbours_ItDiesFromUnderpopulationNextRound(): void
    {
        $columnNumber = 2;
        $lineNumber = 2;
        $cell1 = new Cell(1, 1);
        $cell2 = new Cell(2, 1);

        $grid = Grid::tryCreate($columnNumber, $lineNumber, [$cell1, $cell2]);

        $gridNextState = $grid->nextState();

        $this->assertFalse($gridNextState->cellIsAliveAtThisPosition($cell1->getColumnPosition(), $cell1->getLinePosition()));
        $this->assertFalse($gridNextState->cellIsAliveAtThisPosition($cell2->getColumnPosition(), $cell2->getLinePosition()));
    }
}
