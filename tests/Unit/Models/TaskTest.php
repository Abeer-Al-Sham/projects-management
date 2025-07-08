<?php

namespace Tests\Unit\Models;

use App\Models\Task;
use PHPUnit\Framework\TestCase;

class TaskTest extends TestCase
{
    /**
     * Test the status_label accessor returns correct labels.
     */
    public function test_status_label_accessor_returns_correct_label(): void
    {
        $task = new Task();
        $task->status = 'pending';
        $this->assertEquals('Pending', $task->status_label);

        $task->status = 'in_progress';
        $this->assertEquals('In Progress', $task->status_label);

        $task->status = 'completed';
        $this->assertEquals('Completed', $task->status_label);

        $task->status = 'on_hold';
        $this->assertEquals('On_hold', $task->status_label);
    }
}