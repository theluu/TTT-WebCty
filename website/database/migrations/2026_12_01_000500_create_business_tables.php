<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->json('title');
            $table->json('summary')->nullable();
            $table->json('description')->nullable();
            $table->string('department')->nullable();
            $table->string('location')->nullable();
            $table->string('employment_type', 30)->nullable();
            $table->string('work_mode', 30)->nullable();
            $table->date('closes_at')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('status', 16)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->json('published_locales')->nullable();
            $table->timestamps();
        });

        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->nullable()->constrained('jobs')->nullOnDelete();
            $table->string('full_name');
            $table->string('email')->index();
            $table->string('phone', 50)->nullable();
            $table->string('portfolio_url', 500)->nullable();
            $table->text('message')->nullable();
            $table->string('cv_path')->nullable();
            $table->string('cv_original_name')->nullable();
            $table->string('cv_mime', 100)->nullable();
            $table->unsignedInteger('cv_size')->nullable();
            $table->string('status', 20)->default('new')->index();
            $table->string('locale', 5)->default('en');
            $table->timestamp('consent_at');
            $table->string('ip', 45)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('contact_leads', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email')->index();
            $table->string('company')->nullable();
            $table->string('country')->nullable();
            $table->string('service_interest', 60)->nullable();
            $table->json('technologies')->nullable();
            $table->string('team_size', 30)->nullable();
            $table->string('timeline', 40)->nullable();
            $table->text('message')->nullable();
            $table->string('status', 20)->default('new')->index();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('locale', 5)->default('en');
            $table->string('source_page', 500)->nullable();
            $table->json('utm')->nullable();
            $table->timestamp('consent_at');
            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_leads');
        Schema::dropIfExists('job_applications');
        Schema::dropIfExists('jobs');
    }
};
