<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    /**
     * Fields na pwede sa mass assignment (create/update).
     */
    protected $fillable = [
        'name',
        'code',
        'description',
        'project_manager_id',
        'start_date',
        'deadline',
        'status',
        'total_price',
        'total_expenses',
        'client_paid',
        'progress',
        'downpayment_receipt_path',
        'fullpayment_receipt_path',
        'created_by',
        'updated_by',
    ];

    /**
     * Casts for proper types.
     */
    protected $casts = [
        'start_date'     => 'date',
        'deadline'       => 'date',
        'total_price'    => 'decimal:2',
        'total_expenses' => 'decimal:2',
        'client_paid'    => 'decimal:2',
        'progress'       => 'integer',
    ];

    /**
     * Project Manager relationship.
     */


    public function manager()
    {
        return $this->belongsTo(User::class, 'project_manager_id');
    }

    /**
     * Creator (who created the project).
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Last updater.
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Accessor: remaining_balance
     * used in Blade as: $project->remaining_balance
     */
    public function getRemainingBalanceAttribute()
    {
        $price = $this->total_price ?? 0;
        $paid  = $this->client_paid ?? 0;

        return max($price - $paid, 0);
    }

    /**
     * Helper: has downpayment receipt?
     */
    public function hasDownpaymentReceipt(): bool
    {
        return ! empty($this->downpayment_receipt_path);
    }

    /**
     * Helper: has full payment receipt?
     */
    public function hasFullpaymentReceipt(): bool
    {
        return ! empty($this->fullpayment_receipt_path);
    }

 public function tasks()
{
    return $this->hasMany(Task::class);
}

public function getProgressAttribute()
{
    $totalTasks = $this->tasks->count();
    if ($totalTasks === 0) return 0;

    return round($this->tasks->avg('progress'));
}

// app/Models/Project.php

public function projectManager()
{
    return $this->belongsTo(User::class, 'project_manager_id');
}



public function team()
{
    return $this->belongsToMany(User::class, 'project_user', 'project_id', 'user_id');
}
public function projects()
{
    return $this->belongsToMany(Project::class, 'project_user');
}

}
