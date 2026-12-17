<?php

namespace App\Http\Controllers;

use App\Models\Segment;
use App\Models\Task;
use App\Models\TaskRun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TaskRunController extends Controller
{
    public function start(Request $request, Task $task): RedirectResponse
    {
        abort_unless($task->user_id === $request->user()->id, 403);
        $this->pauseRunning($request);

        $run = $task->runs()->create(['status' => 'running']);
        $run->segments()->create(['started_at' => now()]);

        return back();
    }

    public function pause(Request $request, TaskRun $run): RedirectResponse
    {
        $this->authorizeRun($request, $run);
        $this->pauseRunning($request);

        return back();
    }

    public function resume(Request $request, TaskRun $run): RedirectResponse
    {
        $this->authorizeRun($request, $run);
        $this->pauseRunning($request);

        $run->update(['status' => 'running']);
        $run->segments()->create(['started_at' => now()]);

        return back();
    }

    public function finish(Request $request, TaskRun $run): RedirectResponse
    {
        $this->authorizeRun($request, $run);
        $run->segments()->whereNull('ended_at')->update(['ended_at' => now()]);
        $run->update(['status' => 'done']);

        return back();
    }

    private function authorizeRun(Request $request, TaskRun $run): void
    {
        abort_unless($request->user()->tasks()->whereKey($run->task_id)->exists(), 403);
    }

    private function pauseRunning(Request $request): void
    {
        $ids = TaskRun::query()
            ->where('status', 'running')
            ->whereIn('task_id', $request->user()->tasks()->select('id'))
            ->pluck('id');

        Segment::query()->whereIn('task_run_id', $ids)->whereNull('ended_at')->update(['ended_at' => now()]);
        TaskRun::query()->whereKey($ids)->update(['status' => 'paused']);
    }
}
