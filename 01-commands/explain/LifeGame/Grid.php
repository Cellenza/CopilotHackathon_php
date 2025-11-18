<?php

namespace LifeGame;

class Grid
{
    private int $numberOfColumns;
    private int $numberOfLines;
    private array $cells;

    private function __construct(int $numberOfColumns, int $numberOfLines, array $cellsList)
    {
        $this->numberOfColumns = $numberOfColumns;
        $this->numberOfLines = $numberOfLines;
        $this->cells = array_fill(0, $numberOfColumns, array_fill(0, $numberOfLines, null));
        
        foreach ($cellsList as $cell) {
            $this->cells[$cell->getColumnPosition() - 1][$cell->getLinePosition() - 1] = $cell;
        }
    }

    public static function tryCreate(int $columnNumber, int $lineNumber, array $cells): Grid
    {
        if ($columnNumber <= 0 || $lineNumber <= 0) {
            throw new \InvalidArgumentException();
        }
        return new Grid($columnNumber, $lineNumber, $cells);
    }

    public function getNumberOfColumns(): int
    {
        return $this->numberOfColumns;
    }

    public function getNumberOfLines(): int
    {
        return $this->numberOfLines;
    }

    public function isEmpty(): bool
    {
        foreach ($this->cells as $column) {
            foreach ($column as $cell) {
                if ($cell !== null) {
                    return false;
                }
            }
        }
        return true;
    }

    public function isFull(): bool
    {
        $count = 0;
        foreach ($this->cells as $column) {
            foreach ($column as $cell) {
                if ($cell !== null) {
                    $count++;
                }
            }
        }
        return $count === $this->numberOfColumns * $this->numberOfLines;
    }

    public function isEqual(Grid $grid): bool
    {
        for ($i = 0; $i < $this->numberOfColumns; $i++) {
            for ($j = 0; $j < $this->numberOfLines; $j++) {
                if (($this->cells[$i][$j] === null && $grid->cells[$i][$j] !== null) ||
                    ($this->cells[$i][$j] !== null && $grid->cells[$i][$j] === null)) {
                    return false;
                }
            }
        }
        return true;
    }

    public function nextState(): Grid
    {
        if ($this->isEmpty()) {
            return $this;
        }

        $nextCells = [];

        for ($columnCount = 1; $columnCount <= $this->numberOfColumns; $columnCount++) {
            for ($lineCount = 1; $lineCount <= $this->numberOfLines; $lineCount++) {
                $numberOfNeighbours = $this->getNumberOfNeighbours($columnCount, $lineCount);

                if ($this->isInSurvival($numberOfNeighbours, $columnCount, $lineCount)) {
                    $nextCells[] = new Cell($columnCount, $lineCount);
                } elseif ($this->isInReproduction($numberOfNeighbours, $columnCount, $lineCount)) {
                    $nextCells[] = new Cell($columnCount, $lineCount);
                }
            }
        }

        return new Grid($this->numberOfColumns, $this->numberOfLines, $nextCells);
    }

    private function isInOverPopulation(int $numberOfNeighbours): bool
    {
        return $numberOfNeighbours > 3;
    }

    private function isInUnderPopulation(int $numberOfNeighbours): bool
    {
        return $numberOfNeighbours < 2;
    }

    private function isInSurvival(int $numberOfNeighbours, int $columnCount, int $lineCount): bool
    {
        if (!$this->cellIsAliveAtThisPosition($columnCount, $lineCount)) {
            return false;
        }

        return !($this->isInOverPopulation($numberOfNeighbours) || $this->isInUnderPopulation($numberOfNeighbours));
    }

    private function isInReproduction(int $numberOfNeighbours, int $columnCount, int $lineCount): bool
    {
        if ($this->cellIsAliveAtThisPosition($columnCount, $lineCount)) {
            return false;
        }

        return $numberOfNeighbours === 3;
    }

    public function cellIsAliveAtThisPosition(int $columnPosition, int $linePosition): bool
    {
        return $this->cells[$columnPosition - 1][$linePosition - 1] !== null;
    }

    private function getNumberOfNeighbours(int $columnPosition, int $linePosition): int
    {
        $neighboursCount = 0;
        
        for ($i = $columnPosition - 1; $i <= $columnPosition + 1; $i++) {
            for ($j = $linePosition - 1; $j <= $linePosition + 1; $j++) {
                if ($i === $columnPosition && $j === $linePosition) {
                    continue;
                }

                if ($this->isNeighbourCell($i, $j) && $this->cells[$i - 1][$j - 1] !== null) {
                    $neighboursCount++;
                }
            }
        }
        
        return $neighboursCount;
    }

    private function isNeighbourCell(int $columnPosition, int $linePosition): bool
    {
        return $columnPosition >= 1 && $columnPosition <= $this->numberOfColumns &&
               $linePosition >= 1 && $linePosition <= $this->numberOfLines;
    }
}
