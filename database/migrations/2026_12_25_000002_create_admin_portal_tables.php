<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('career_applications', function (Blueprint $table) {
            $table->string('training_course')->nullable()->after('role');
            $table->string('graduation_degree')->nullable()->after('experience');
            $table->string('training_mode')->nullable()->after('graduation_degree');
            $table->boolean('interested_in_ppo')->default(false)->after('training_mode');
            $table->string('resume_original_name')->nullable()->after('portfolio_url');
        });

        Schema::create('ai_evaluations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('designation')->nullable();
            $table->string('experience_years')->nullable();
            $table->unsignedTinyInteger('ai_score')->default(0);
            $table->string('ip_location')->nullable();
            $table->string('utr_number')->nullable();
            $table->string('payment_status')->default('pending'); // pending, verified, failed
            $table->text('suitability_summary')->nullable();
            $table->timestamps();
        });

        Schema::create('ai_builders', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('target_role');
            $table->string('utr_number')->nullable();
            $table->string('payment_status')->default('pending'); // pending, verified
            $table->string('status')->default('draft'); // draft, generated, verified
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->default('Enterprise AI');
            $table->string('cover_image')->nullable();
            $table->string('excerpt', 400)->nullable();
            $table->longText('content');
            $table->string('status')->default('published'); // draft, published
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blogs');
        Schema::dropIfExists('ai_builders');
        Schema::dropIfExists('ai_evaluations');
        Schema::table('career_applications', function (Blueprint $table) {
            $table->dropColumn([
                'training_course',
                'graduation_degree',
                'training_mode',
                'interested_in_ppo',
                'resume_original_name',
            ]);
        });
    }
};
