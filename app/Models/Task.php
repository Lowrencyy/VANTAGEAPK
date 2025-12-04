<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'project_id',
        'assigned_to_id',
        'created_by_id',
        'title',
        'description',
        'status',
        'priority',
        'due_date',
        'progress',
    ];

    protected $casts = [
        'due_date' => 'date',
        'progress' => 'integer',
    ];

    // BELONGS TO PROJECT 
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // ASSIGN TABLE
    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to_id');
    }

    // DOCUMENTS CREATE BY ADMIN , PM , EXECUTIVE CONNECTION OF TABLE
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

 public function task()
{
    return $this->belongsTo(Task::class);
}

public function items()
{
    return $this->hasMany(\App\Models\TaskItem::class);
}

}
