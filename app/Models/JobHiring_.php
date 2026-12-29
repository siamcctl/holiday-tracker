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
    'status',
    'manager_status',
    'hr_status',
    'admin_status',

    'submitted_at',
    'approved_at',
    'closed_at',
])]

class JobHirings extends Model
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
    public function reportingUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporting_to_user_id', 'id');
    }
    public function replacedEmployee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'replaced_employee_id', 'id');
    }
    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_manager', 'id');
    }
    public function hr(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_hr', 'id');
    }
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_admin', 'id');
    }


    protected function casts(): array
    {
        return [
            'posting_platforms' => 'array',
        ];
    }
}
