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
        Schema::table('job_hirings', function (Blueprint $table) {
            $table->dropColumn([
                // 'approved_by_manager',
                // 'approved_by_hr',
                // 'approved_by_admin',
                'submitted_at',
                'approved_at',
                'closed_at',
            ]);

            $roles = ['manager', 'hr', 'admin'];
            $statuses = ['pending', 'approved', 'on_hold', 'rejected'];

            foreach ($roles as $role) {
                foreach ($statuses as $status) {
                    $table->unsignedBigInteger("{$role}_{$status}_by")->nullable();
                    $table->timestamp("{$role}_{$status}_at")->nullable();
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_hirings', function (Blueprint $table) {
            //
        });
    }
};
