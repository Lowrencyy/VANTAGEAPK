<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

protected $fillable = [
    'project_id',
    'assigned_to_id',
    'previous_owner_id',

    'reassigned_by_id',
    'reassigned_at',
    'reassignment_notes',

    'reopened_by_id',
    'reopened_at',
    'reopen_notes',

    'created_by',
    'approved_by',

    'title',
    'description',
    'due_date',

    'started_at',
    'finished_at',
    'approved_at',
    'accepted_at',

    'status',
    'priority',
    'progress',
];

    protected $casts = [
        'due_date' => 'datetime',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
        'approved_at' => 'datetime',
        'accepted_at' => 'datetime',
        'reassigned_at' => 'datetime',
        'reopened_at' => 'datetime',
    ];

    // ==========================================
    // RELATIONSHIPS
    // ==========================================

    /**
     * Get the project that owns the task
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Get the user assigned to this task
     */
    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to_id');
    }

    /**
     * Get the user who created this task
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who approved this task
     */
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get the previous owner of this task (for reassignment)
     */
    public function previousOwner()
    {
        return $this->belongsTo(User::class, 'previous_owner_id');
    }

    /**
     * Get the user who reassigned this task
     */
    public function reassignedBy()
    {
        return $this->belongsTo(User::class, 'reassigned_by_id');
    }

    /**
     * Get the user who reopened this task
     */
    public function reopenedBy()
    {
        return $this->belongsTo(User::class, 'reopened_by_id');
    }

    /**
     * Get all checklist items for this task
     */
   public function items()
{
    return $this->hasMany(TaskItem::class);
}

public function getProgressAttribute()
{
    $total = $this->items->count();
    if ($total === 0) return 0;

    $completed = $this->items->where('is_completed', 1)->count();
    return round(($completed / $total) * 100);
}

}