<?php

namespace LifeGame;

class Game
{
    private Grid $grid;
    private bool $isFinished;

    public function __construct(Grid $grid)
    {
        $this->grid = $grid;
        $this->isFinished = false;
    }

    public function run(): void
    {
        $nextGrid = $this->grid->nextState();

        if ($this->grid->isEqual($nextGrid)) {
            $this->isFinished = true;
        }
        
        $this->grid = $nextGrid;
    }

    public function isFinished(): bool
    {
        return $this->isFinished;
    }

    public function gridIsEmpty(): bool
    {
        return $this->grid->isEmpty();
    }
}
