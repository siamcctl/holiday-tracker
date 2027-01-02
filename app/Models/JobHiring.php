<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'branch_id',
    'department_id',
    'designation_id',
    'reporting_to_user_id',
    'replaced_employee_id',
    'hiring_code',
    'title',
    'hiring_reason',
    'employment_type',
    'priority',
    'justification',
    'key_requirements_summary',
    'target_joining_date',
    'last_working_day',
    'headcount',
    'headcount_filled',
    'posting_platforms',
    'salary_min',
    'salary_max',
    'is_budgeted',
    'created_by_type',
    'created_by',
    'approved_by_manager',
    'approved_by_hr',
    'approved_by_admin',

    // 'status',

    'manager_status',
    'hr_status',
    'admin_status',

    // 'submitted_at',
    // 'approved_at',
    // 'closed_at',

    // Manager Status Tracking Columns
    'manager_pending_by',
    'manager_pending_at',
    'manager_approved_by',
    'manager_approved_at',
    'manager_on_hold_by',
    'manager_on_hold_at',
    'manager_rejected_by',
    'manager_rejected_at',

    // HR Status Tracking Columns
    'hr_pending_by',
    'hr_pending_at',
    'hr_approved_by',
    'hr_approved_at',
    'hr_on_hold_by',
    'hr_on_hold_at',
    'hr_rejected_by',
    'hr_rejected_at',

    // Admin Status Tracking Columns
    'admin_pending_by',
    'admin_pending_at',
    'admin_approved_by',
    'admin_approved_at',
    'admin_on_hold_by',
    'admin_on_hold_at',
    'admin_rejected_by',
    'admin_rejected_at',
])]

class JobHiring extends Model
{

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }
    public function designation(): BelongsTo
    {
        return $this->belongsTo(Designation::class, 'designation_id', 'id');
    }
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }


    // public function manager(): BelongsTo
    // {
    //     return $this->belongsTo(User::class, 'approved_by_manager', 'id');
    // }
    // public function hr(): BelongsTo
    // {
    //     return $this->belongsTo(User::class, 'approved_by_hr', 'id');
    // }
    // public function admin(): BelongsTo
    // {
    //     return $this->belongsTo(User::class, 'approved_by_admin', 'id');
    // }


    // ==========================================
    // Manager Status Tracking Relationships
    // ==========================================

    public function managerPendingBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_pending_by');
    }

    public function managerApprovedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_approved_by');
    }

    public function managerOnHoldBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_on_hold_by');
    }

    public function managerRejectedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_rejected_by');
    }

    // ==========================================
    // HR Status Tracking Relationships
    // ==========================================

    public function hrPendingBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'hr_pending_by');
    }

    public function hrApprovedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'hr_approved_by');
    }

    public function hrOnHoldBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'hr_on_hold_by');
    }

    public function hrRejectedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'hr_rejected_by');
    }

    // ==========================================
    // Admin Status Tracking Relationships
    // ==========================================

    public function adminPendingBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_pending_by');
    }

    public function adminApprovedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_approved_by');
    }

    public function adminOnHoldBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_on_hold_by');
    }

    public function adminRejectedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_rejected_by');
    }


    protected function casts(): array
    {
        return [
            'posting_platforms' => 'array',
        ];
    }
}
