<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
    'project_id',
    'assigned_to_id',
    'created_by',     
     'finished_at' => 'datetime',
    'approved_by',  
    'title',
    'description',
    'status',
    'priority',
    'due_date',
    'started_at',     
    'approved_at',    
    'progress',
];


    protected $casts = [
 'due_date' => 'date',
    'started_at' => 'datetime',
    'approved_at' => 'datetime',
    'progress' => 'integer',
      'finished_at' => 'datetime',
    ];

    // BELONGS TO PROJECT 
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // USER ASSIGNED TO TASK
    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to_id');
    }

    // TASK CREATOR (ADMIN / PM / EXECUTIVE)
  public function createdBy()
{
    return $this->belongsTo(\App\Models\User::class, 'created_by');
}

public function approvedBy()
{
    return $this->belongsTo(\App\Models\User::class, 'approved_by');
}



    // CHECKLIST ITEMS
    public function items()
    {
        return $this->hasMany(TaskItem::class);
    }

    
    
}
