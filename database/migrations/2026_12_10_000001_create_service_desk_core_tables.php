<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120)->unique();
            $table->string('code', 24)->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });

        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained()->restrictOnDelete();
            $table->string('name', 120);
            $table->string('code', 24);
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
            $table->unique(['department_id', 'name']);
            $table->unique(['department_id', 'code']);
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('team_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 120);
            $table->string('email')->unique();
            $table->timestampTz('email_verified_at')->nullable();
            $table->string('password');
            $table->string('timezone', 64)->default('UTC');
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestampsTz();
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80)->unique();
            $table->string('label', 120);
            $table->timestampsTz();
        });

        Schema::create('role_user', function (Blueprint $table) {
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->primary(['role_id', 'user_id']);
        });

        Schema::create('ticket_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('ticket_categories')->nullOnDelete();
            $table->string('name', 120);
            $table->string('code', 40)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });

        Schema::create('ticket_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('key', 32)->unique();
            $table->string('label', 80);
            $table->boolean('is_terminal')->default(false);
            $table->unsignedSmallInteger('sort_order');
            $table->timestampsTz();
        });

        Schema::create('ticket_priorities', function (Blueprint $table) {
            $table->id();
            $table->string('key', 24)->unique();
            $table->string('label', 40);
            $table->unsignedSmallInteger('level')->unique();
            $table->timestampsTz();
        });

        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->string('ticket_number', 32)->unique();
            $table->foreignId('requester_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('assignee_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('team_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('ticket_categories')->nullOnDelete();
            $table->foreignId('status_id')->constrained('ticket_statuses')->restrictOnDelete();
            $table->foreignId('priority_id')->constrained('ticket_priorities')->restrictOnDelete();
            $table->string('type', 24);
            $table->string('source', 24)->default('portal');
            $table->string('subject', 180);
            $table->text('description');
            $table->timestampTz('first_response_due_at')->nullable();
            $table->timestampTz('resolution_due_at')->nullable();
            $table->timestampTz('first_responded_at')->nullable();
            $table->timestampTz('resolved_at')->nullable();
            $table->timestampTz('closed_at')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();

            $table->index(['status_id', 'priority_id', 'created_at'], 'tickets_queue_idx');
            $table->index(['assignee_id', 'status_id', 'updated_at'], 'tickets_assignee_idx');
            $table->index(['team_id', 'status_id', 'created_at'], 'tickets_team_idx');
            $table->index(['requester_id', 'created_at'], 'tickets_requester_idx');
        });

        Schema::create('ticket_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained()->cascadeOnDelete();
            $table->foreignId('author_id')->constrained('users')->restrictOnDelete();
            $table->text('body');
            $table->boolean('is_internal')->default(false);
            $table->timestampsTz();
            $table->index(['ticket_id', 'created_at']);
        });

        Schema::create('ticket_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained()->restrictOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('event', 80);
            $table->jsonb('old_values')->nullable();
            $table->jsonb('new_values')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->index(['ticket_id', 'created_at']);
        });

        Schema::create('sla_policies', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->foreignId('priority_id')->nullable()->constrained('ticket_priorities')->nullOnDelete();
            $table->unsignedInteger('first_response_minutes');
            $table->unsignedInteger('resolution_minutes');
            $table->string('calendar_type', 20)->default('calendar');
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });

        Schema::create('ticket_sla_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('policy_id')->nullable()->constrained('sla_policies')->nullOnDelete();
            $table->jsonb('policy_snapshot');
            $table->timestampTz('response_due_at')->nullable();
            $table->timestampTz('resolution_due_at')->nullable();
            $table->timestampTz('first_responded_at')->nullable();
            $table->timestampTz('resolved_at')->nullable();
            $table->timestampTz('response_breached_at')->nullable();
            $table->timestampTz('resolution_breached_at')->nullable();
            $table->timestampsTz();
        });

        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('inventory_tag', 64)->unique();
            $table->string('name', 160);
            $table->string('asset_type', 40);
            $table->string('serial_number', 120)->nullable();
            $table->string('status', 24)->default('in_service');
            $table->foreignId('assigned_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('purchased_at')->nullable();
            $table->date('warranty_expires_at')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();
        });

        Schema::create('ticket_asset', function (Blueprint $table) {
            $table->foreignId('ticket_id')->constrained()->cascadeOnDelete();
            $table->foreignId('asset_id')->constrained()->restrictOnDelete();
            $table->foreignId('linked_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('created_at')->useCurrent();
            $table->primary(['ticket_id', 'asset_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE tickets ADD CONSTRAINT tickets_type_check CHECK (type IN ('incident', 'service_request'))");
            DB::statement("ALTER TABLE tickets ADD CONSTRAINT tickets_source_check CHECK (source IN ('portal', 'email', 'phone', 'agent', 'api'))");
            DB::statement("ALTER TABLE sla_policies ADD CONSTRAINT sla_calendar_type_check CHECK (calendar_type IN ('calendar', 'business'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_asset');
        Schema::dropIfExists('assets');
        Schema::dropIfExists('ticket_sla_records');
        Schema::dropIfExists('sla_policies');
        Schema::dropIfExists('ticket_activity_logs');
        Schema::dropIfExists('ticket_comments');
        Schema::dropIfExists('tickets');
        Schema::dropIfExists('ticket_priorities');
        Schema::dropIfExists('ticket_statuses');
        Schema::dropIfExists('ticket_categories');
        Schema::dropIfExists('role_user');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('users');
        Schema::dropIfExists('teams');
        Schema::dropIfExists('departments');
    }
};
