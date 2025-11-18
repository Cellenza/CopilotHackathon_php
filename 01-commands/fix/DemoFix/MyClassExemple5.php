<?php
namespace DemoFix;

class MyClassExemple5
{
    /**
     * Runs the tasks with a specified maximum number of concurrent tasks.
     * Note: PHP doesn't have native async/await like C#, so this simulates sequential execution.
     * 
     * @param int $maxConcurrentTasks The maximum number of concurrent tasks.
     * @param int $totalTasks The total number of tasks to run.
     */
    public static function run(int $maxConcurrentTasks, int $totalTasks): void
    {
        $tasks = [];
        for ($i = 0; $i < $totalTasks; $i++) {
            // Simulate work
            sleep(1);
            echo "Task {$i} completed.\n";
        }
    }
}
