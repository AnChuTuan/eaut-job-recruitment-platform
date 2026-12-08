<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jobs', function (Blueprint $table): void {
            $table->index(['status', 'deadline'], 'jobs_status_deadline_idx');
            $table->index('category', 'jobs_category_idx');
            $table->index('location', 'jobs_location_idx');
        });

        Schema::table('audit_logs', function (Blueprint $table): void {
            $table->index(['target_type', 'target_id'], 'audit_logs_target_idx');
        });

        Schema::table('notifications', function (Blueprint $table): void {
            $table->index(['user_id', 'is_read'], 'notifications_user_read_idx');
        });
    }

    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table): void {
            $table->dropIndex('jobs_status_deadline_idx');
            $table->dropIndex('jobs_category_idx');
            $table->dropIndex('jobs_location_idx');
        });

        Schema::table('audit_logs', function (Blueprint $table): void {
            $table->dropIndex('audit_logs_target_idx');
        });

        Schema::table('notifications', function (Blueprint $table): void {
            $table->dropIndex('notifications_user_read_idx');
        });
    }
};
