<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskRun extends Model
{
    protected $fillable = ['task_id', 'status'];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }
    
    public function segments()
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
