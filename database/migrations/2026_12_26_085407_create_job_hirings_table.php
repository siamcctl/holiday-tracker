<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('job_hirings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('branch_id')->constrained()->restrictOnDelete();
            $table->foreignId('department_id')->constrained()->restrictOnDelete();
            $table->foreignId('designation_id')->constrained()->restrictOnDelete();
            // $table->foreignId('reporting_to_user_id')->constrained('users')->restrictOnDelete();
            // $table->foreignId('replaced_employee_id')->nullable()->constrained('users')->nullOnDelete(); //

            $table->string('hiring_code');
            $table->string('title');

            $table->string('hiring_reason');  //
            $table->string('employment_type');
            $table->string('priority')->default('normal');

            $table->text('justification');
            $table->text('key_requirements_summary');
            $table->date('target_joining_date')->nullable();

            // $table->date('last_working_day')->nullable();  //

            $table->unsignedSmallInteger('headcount')->default(1);
            // $table->unsignedSmallInteger('headcount_filled')->default(0);

            $table->json('posting_platforms')->nullable();

            $table->decimal('salary_min', 12, 2)->nullable();
            $table->decimal('salary_max', 12, 2)->nullable();
            $table->boolean('is_budgeted')->nullable();

            $table->string('created_by_type')->nullable();
            $table->unsignedInteger('created_by');

            // Don't need for current planning
            // $table->unsignedInteger('approved_by_manager')->nullable();
            // $table->unsignedInteger('approved_by_hr')->nullable();
            // $table->unsignedInteger('approved_by_admin')->nullable();

            // $table->unsignedTinyInteger('status')->default(0)->index();
            $table->unsignedTinyInteger('manager_status')->default(0)->index();
            $table->unsignedTinyInteger('hr_status')->default(0)->index();
            $table->unsignedTinyInteger('admin_status')->default(0)->index();

            // Manager Status Tracking Columns
            $table->unsignedBigInteger('manager_pending_by')->nullable();
            $table->timestamp('manager_pending_at')->nullable();
            $table->unsignedBigInteger('manager_approved_by')->nullable();
            $table->timestamp('manager_approved_at')->nullable();
            $table->unsignedBigInteger('manager_on_hold_by')->nullable();
            $table->timestamp('manager_on_hold_at')->nullable();
            $table->unsignedBigInteger('manager_rejected_by')->nullable();
            $table->timestamp('manager_rejected_at')->nullable();

            // HR Status Tracking Columns
            $table->unsignedBigInteger('hr_pending_by')->nullable();
            $table->timestamp('hr_pending_at')->nullable();
            $table->unsignedBigInteger('hr_approved_by')->nullable();
            $table->timestamp('hr_approved_at')->nullable();
            $table->unsignedBigInteger('hr_on_hold_by')->nullable();
            $table->timestamp('hr_on_hold_at')->nullable();
            $table->unsignedBigInteger('hr_rejected_by')->nullable();
            $table->timestamp('hr_rejected_at')->nullable();

            // Admin Status Tracking Columns
            $table->unsignedBigInteger('admin_pending_by')->nullable();
            $table->timestamp('admin_pending_at')->nullable();
            $table->unsignedBigInteger('admin_approved_by')->nullable();
            $table->timestamp('admin_approved_at')->nullable();
            $table->unsignedBigInteger('admin_on_hold_by')->nullable();
            $table->timestamp('admin_on_hold_at')->nullable();
            $table->unsignedBigInteger('admin_rejected_by')->nullable();
            $table->timestamp('admin_rejected_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['department_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_hirings');
    }
};
