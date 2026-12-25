<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // RBAC on users
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('super_admin')->after('email'); // super_admin, sales, hr, marketing
            $table->boolean('is_active')->default(true)->after('role');
        });

        // Upgrade inquiries for Kanban, notes, assignment, ROI metadata, UTM, soft deletes
        Schema::table('inquiries', function (Blueprint $table) {
            $table->string('assigned_to')->nullable()->after('status');
            $table->date('follow_up_date')->nullable()->after('assigned_to');
            $table->decimal('estimated_value', 12, 2)->nullable()->after('follow_up_date');
            $table->string('utm_source')->nullable()->after('source_page');
            $table->text('internal_notes')->nullable()->after('message');
            $table->softDeletes();
        });

        // Upgrade career_applications for resume file storage, interview scoring & soft deletes
        Schema::table('career_applications', function (Blueprint $table) {
            $table->string('resume_path')->nullable()->after('resume_original_name');
            $table->unsignedTinyInteger('interview_score')->nullable()->after('status');
            $table->text('interviewer_notes')->nullable()->after('interview_score');
            $table->dateTime('interview_at')->nullable()->after('interviewer_notes');
            $table->softDeletes();
        });

        // Appi AI Chat Transcripts
        Schema::create('appi_chat_logs', function (Blueprint $table) {
            $table->id();
            $table->string('session_id', 80)->index();
            $table->string('topic')->default('general');
            $table->text('user_message');
            $table->text('bot_reply');
            $table->string('ip_address', 45)->nullable();
            $table->boolean('captured_lead')->default(false);
            $table->timestamps();
        });

        // Dynamic Job Openings (drives /careers)
        Schema::create('job_openings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('team')->default('Product Engineering');
            $table->string('location')->default('Pune / Satara / Hybrid');
            $table->string('type')->default('Full-Time');
            $table->string('experience')->nullable();
            $table->text('summary');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Dynamic Instagram Gallery Posts (drives homepage #instagram)
        Schema::create('instagram_posts', function (Blueprint $table) {
            $table->id();
            $table->string('image_path');
            $table->string('category')->default('Inside Daxton');
            $table->string('tag')->default('STUDIO');
            $table->text('caption');
            $table->string('likes_label')->default('0');
            $table->string('posted_label')->default('Today');
            $table->string('permalink')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });

        // Site Settings Key-Value Store
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group')->default('general');
            $table->timestamps();
        });

        // Audit Logs
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('actor_name')->default('System');
            $table->string('action');
            $table->string('target_type')->nullable();
            $table->string('target_id')->nullable();
            $table->text('details')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });

        // Kharchify-style Expense & Income Tracker
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('expense'); // expense | income
            $table->string('title');
            $table->string('category')->default('Operations');
            $table->decimal('amount', 12, 2);
            $table->string('payment_method')->default('UPI'); // UPI, Bank, Card, Cash
            $table->string('office')->default('Pune'); // Pune, Satara, Remote, Shared
            $table->string('vendor')->nullable();
            $table->string('reference_no')->nullable();
            $table->date('txn_date');
            $table->text('notes')->nullable();
            $table->string('recorded_by')->nullable();
            $table->timestamps();
        });

        // Digital Marketing Agency: Clients
        Schema::create('agency_clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('industry')->nullable();
            $table->string('contact_name')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('instagram_handle')->nullable();
            $table->string('website_url')->nullable();
            $table->decimal('monthly_retainer', 12, 2)->default(0);
            $table->string('services_scope')->nullable();
            $table->string('account_manager')->nullable();
            $table->string('status')->default('active'); // onboarding, active, paused, completed
            $table->date('renewal_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Digital Marketing Agency: Ad Campaigns
        Schema::create('agency_campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_client_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('platform')->default('Meta / Instagram'); // Meta / Instagram, Google Ads, SEO, LinkedIn, YouTube
            $table->decimal('budget', 12, 2)->default(0);
            $table->decimal('spent', 12, 2)->default(0);
            $table->unsignedInteger('impressions')->default(0);
            $table->unsignedInteger('clicks')->default(0);
            $table->unsignedInteger('leads_generated')->default(0);
            $table->string('status')->default('live'); // planning, live, paused, completed
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->timestamps();
        });

        // Digital Marketing Agency: Content Calendar
        Schema::create('content_calendar_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_client_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('platform')->default('Instagram');
            $table->string('content_type')->default('Reel'); // Reel, Carousel, Post, Story, Blog, Ad
            $table->date('publish_date');
            $table->string('status')->default('idea'); // idea, design, review, scheduled, posted
            $table->string('owner')->nullable();
            $table->string('asset_link')->nullable();
            $table->text('caption_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_calendar_items');
        Schema::dropIfExists('agency_campaigns');
        Schema::dropIfExists('agency_clients');
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('instagram_posts');
        Schema::dropIfExists('job_openings');
        Schema::dropIfExists('appi_chat_logs');
        Schema::table('career_applications', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn(['resume_path', 'interview_score', 'interviewer_notes', 'interview_at']);
        });
        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn(['assigned_to', 'follow_up_date', 'estimated_value', 'utm_source', 'internal_notes']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_active']);
        });
    }
};
