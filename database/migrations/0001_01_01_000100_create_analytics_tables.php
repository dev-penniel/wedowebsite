<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analytics_visitors', function (Blueprint $table) {
            $table->id();
            $table->string('uuid', 64)->unique();
            $table->boolean('is_returning')->default(false);
            $table->string('country', 80)->nullable();
            $table->string('country_code', 2)->nullable()->index();
            $table->string('timezone', 64)->nullable();
            $table->string('device_type', 20)->nullable()->index();
            $table->string('browser', 40)->nullable();
            $table->string('os', 40)->nullable();
            $table->string('language', 12)->nullable();
            $table->timestamp('first_seen_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();
        });

        Schema::create('analytics_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visitor_id')->constrained('analytics_visitors')->cascadeOnDelete();
            $table->string('token', 64)->unique();
            $table->timestamp('started_at')->index();
            $table->timestamp('last_activity_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->unsignedInteger('duration')->default(0);
            $table->unsignedInteger('page_views_count')->default(0);
            $table->boolean('is_bounce')->default(true);
            $table->boolean('is_engaged')->default(false);
            $table->string('landing_page', 2048)->nullable();
            $table->string('exit_page', 2048)->nullable();
            $table->text('referrer')->nullable();
            $table->string('referrer_domain')->nullable()->index();
            $table->string('source')->nullable()->index();
            $table->string('medium')->nullable();
            $table->string('campaign')->nullable();
            $table->string('term')->nullable();
            $table->string('content')->nullable();
            $table->string('device_type', 20)->nullable();
            $table->string('browser', 40)->nullable();
            $table->string('os', 40)->nullable();
            $table->string('country', 80)->nullable();
            $table->string('country_code', 2)->nullable();
            $table->boolean('consent')->default(true);
            $table->timestamps();
        });

        Schema::create('analytics_page_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('analytics_sessions')->cascadeOnDelete();
            $table->foreignId('visitor_id')->constrained('analytics_visitors')->cascadeOnDelete();
            $table->string('path', 255)->index();
            $table->string('url', 2048)->nullable();
            $table->string('title')->nullable();
            $table->text('referrer')->nullable();
            $table->unsignedInteger('duration')->default(0);
            $table->timestamp('viewed_at')->index();
            $table->timestamps();

            $table->index(['session_id', 'viewed_at']);
            $table->index(['visitor_id', 'viewed_at']);
        });

        Schema::create('analytics_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->nullable()->constrained('analytics_sessions')->cascadeOnDelete();
            $table->foreignId('visitor_id')->nullable()->constrained('analytics_visitors')->cascadeOnDelete();
            $table->string('name')->index();
            $table->string('path', 255)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('occurred_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analytics_events');
        Schema::dropIfExists('analytics_page_views');
        Schema::dropIfExists('analytics_sessions');
        Schema::dropIfExists('analytics_visitors');
    }
};
