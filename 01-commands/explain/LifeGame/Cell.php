<?php

namespace LifeGame;

class Cell
{
    private int $columnPosition;
    private int $linePosition;

    public function __construct(int $columnPosition, int $linePosition)
    {
        $this->columnPosition = $columnPosition;
        $this->linePosition = $linePosition;
    }

    public function getColumnPosition(): int
    {
        return $this->columnPosition;
    }

    public function getLinePosition(): int
    {
        return $this->linePosition;
    }
}
