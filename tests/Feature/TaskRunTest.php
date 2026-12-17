<?php

use App\Models\Task;
use App\Models\User;

it('zählt Pausen nicht mit', function () {
    $task = Task::create(['user_id' => User::factory()->create()->id, 'title' => 'Code Review']);
    $run = $task->runs()->create();
    $run->segments()->create(['started_at' => '2026-12-17 09:00', 'ended_at' => '2026-12-17 10:00']);
    $run->segments()->create(['started_at' => '2026-12-17 10:15', 'ended_at' => '2026-12-17 11:45']);

    expect($run->durationInSeconds())->toBe(9000); // 2 h 30
});
