<?php

namespace App\Http\Controllers;

use App\Models\Segment;
use App\Models\Task;
use App\Models\TaskRun;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CalendarController extends Controller
{
    public function index(Request $request): Response
    {
        $events = $request->user()->tasks()->with('runs.segments')->get()
            ->flatMap(fn (Task $task) => $task->runs->flatMap(
                fn (TaskRun $run) => $run->segments->map(fn (Segment $segment) => [
                    'title' => $task->title,
                    'start' => $segment->started_at->toIso8601String(),
                    'end' => ($segment->ended_at ?? now())->toIso8601String(),
                ])
            ));

        return Inertia::render('calendar/index', ['events' => $events]);
    }
}
