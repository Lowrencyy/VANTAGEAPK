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

    // Belongs to project
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // Assigned employee
    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to_id');
    }

    // Created by (ADMIN / EXEC / PM)
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }
}
