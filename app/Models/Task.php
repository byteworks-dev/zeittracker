<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['user_id', 'category_id', 'title', 'archived_at'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    public function runs()
    {
        return $this->hasMany(TaskRun::class);
    }
}
