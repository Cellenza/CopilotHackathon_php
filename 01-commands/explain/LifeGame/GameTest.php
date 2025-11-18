<?php

namespace LifeGame;

use PHPUnit\Framework\TestCase;

class GameTest extends TestCase
{
    public function testGivenAnGridWithAllCellsDead_TheGameIsFinishedAfterThFirstRound(): void
    {
        $grid = Grid::tryCreate(1, 1, []);
        $game = new Game($grid);

        $game->run();

        $this->assertTrue($game->isFinished());
    }

    public function testGivenInitialState_ThenNotFinished(): void
    {
        $grid = Grid::tryCreate(1, 1, []);
        $game = new Game($grid);

        $this->assertFalse($game->isFinished());
    }

    public function testGivenA1xA1GridWith1Cell_GameIsNotFinishedAfterOneRound(): void
    {
        $cell = new Cell(1, 1);
        $grid = Grid::tryCreate(1, 1, [$cell]);

        $game = new Game($grid);

        $game->run();

        $this->assertFalse($game->isFinished());
    }

    public function testGivenA1xA1GridWithCell_GameIsFinishedAfterTwoRounds(): void
    {
        $cell = new Cell(1, 1);
        $grid = Grid::tryCreate(1, 1, [$cell]);

        $game = new Game($grid);

        $game->run();
        $game->run();

        $this->assertTrue($game->isFinished());
    }

    public function testGivenA2xA2GridWith2Cells_GameIsFinishedAfterTwoRounds(): void
    {
        $cell1 = new Cell(1, 1);
        $cell2 = new Cell(1, 1);
        $grid = Grid::tryCreate(2, 2, [$cell1, $cell2]);

        $game = new Game($grid);
        $game->run();
        $game->run();
        
        $this->assertTrue($game->isFinished());
    }

    public function testGivenA2xA2GridWith3Cells_GameIsFinishedAfterTwoRounds(): void
    {
        $cell1 = new Cell(1, 1);
        $cell2 = new Cell(1, 2);
        $cell3 = new Cell(2, 1);
        $grid = Grid::tryCreate(2, 2, [$cell1, $cell2, $cell3]);

        $game = new Game($grid);
        $game->run();
        $game->run();
        
        $this->assertTrue($game->isFinished());
        $this->assertFalse($game->gridIsEmpty());
    }

    public function testGivenABlockInA4x4Grid_GameIsFinishedAfterOneRound(): void
    {
        // Arrange
        $cell1 = new Cell(2, 2);
        $cell2 = new Cell(2, 3);
        $cell3 = new Cell(3, 2);
        $cell4 = new Cell(3, 3);
        $grid = Grid::tryCreate(4, 4, [$cell1, $cell2, $cell3, $cell4]);
        $game = new Game($grid);

        // Act
        $game->run();

        // Assert
        $this->assertTrue($game->isFinished());
    }

    public function testGiven3CellsInA2x3Grid_GameIsNotFinishedAfterOneRound(): void
    {
        // Arrange
        $cell1 = new Cell(1, 1);
        $cell2 = new Cell(2, 2);
        $cell3 = new Cell(1, 3);
        $grid = Grid::tryCreate(2, 3, [$cell1, $cell2, $cell3]);
        $game = new Game($grid);

        // Act
        $game->run();

        // Assert
        $this->assertFalse($game->isFinished());
    }

    public function testGiven6CellsInA4x3Grid_GameIsNotFinishedAfterOneRound(): void
    {
        // Arrange
        $cell1 = new Cell(2, 1);
        $cell2 = new Cell(3, 1);
        $cell3 = new Cell(2, 2);
        $cell4 = new Cell(3, 2);
        $cell5 = new Cell(2, 3);
        $cell6 = new Cell(3, 3);
        $grid = Grid::tryCreate(4, 3, [$cell1, $cell2, $cell3, $cell4, $cell5, $cell6]);
        $game = new Game($grid);

        // Act
        $game->run();

        // Assert
        $this->assertFalse($game->isFinished());
    }
}
