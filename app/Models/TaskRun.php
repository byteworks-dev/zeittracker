<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TaskRun extends Model
{
    protected $fillable = ['task_id', 'status'];

    /** @return BelongsTo<Task, $this> */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /** @return HasMany<Segment, $this> */
    public function segments(): HasMany
    {
        return $this->hasMany(Segment::class);
    }

    public function durationInSeconds(): int
    {
        return (int) $this->segments->sum(
            fn (Segment $s) => $s->started_at->diffInSeconds($s->ended_at ?? now())
        );
    }
}
