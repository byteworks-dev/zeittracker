<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskRun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TaskController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('tasks/index', [
            'tasks' => $request->user()->tasks()
                ->whereNull('archived_at')->latest()->get(['id', 'title']),
            'openRuns' => TaskRun::query()
                ->whereIn('task_id', $request->user()->tasks()->select('id'))
                ->where('status', '!=', 'done')
                ->with('segments')
                ->get()
                ->map(fn (TaskRun $run) => [
                    'id' => $run->id,
                    'title' => $run->task()->value('title'),
                    'status' => $run->status,
                    'seconds' => $run->durationInSeconds(),
                ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['title' => 'required|string|max:255']);
        $request->user()->tasks()->create($data);

        return back();
    }

    public function archive(Request $request, Task $task): RedirectResponse
    {
        abort_unless($task->user_id === $request->user()->id, 403);
        $task->update(['archived_at' => now()]);

        return back();
    }
}
