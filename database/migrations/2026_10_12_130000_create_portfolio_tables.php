<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Translatable columns are JSON objects keyed by locale: {"ar": "...", "en": "..."}.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->json('title');
            $table->json('headline')->nullable();
            $table->json('bio')->nullable();
            $table->json('location')->nullable();
            $table->json('traits')->nullable();
            $table->json('training')->nullable();
            $table->unsignedSmallInteger('career_started_year')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('instagram')->nullable();
            $table->string('email')->nullable();
            $table->json('social_links')->nullable();
            $table->json('seo_title')->nullable();
            $table->json('seo_description')->nullable();
            $table->timestamps();
        });

        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->json('description')->nullable();
            $table->string('icon')->nullable();
            $table->unsignedInteger('sort')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('tools', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('sort')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('kind', 20)->index();
            $table->string('brand')->nullable();
            $table->json('specs')->nullable();
            $table->unsignedInteger('sort')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->json('organization');
            $table->json('role')->nullable();
            $table->json('description')->nullable();
            $table->date('started_on');
            $table->date('ended_on')->nullable();
            $table->timestamps();

            $table->index(['started_on']);
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('categories')->restrictOnDelete();
            $table->json('name');
            $table->string('slug', 120);
            $table->json('intro')->nullable();
            $table->json('seo_title')->nullable();
            $table->json('seo_description')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();

            $table->unique(['parent_id', 'slug']);
            $table->index(['parent_id', 'sort']);
        });

        Schema::create('works', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->json('title');
            $table->string('slug', 160)->unique();
            $table->string('kind', 20);
            $table->string('video_url')->nullable();
            $table->unsignedInteger('video_duration')->nullable();
            $table->json('client')->nullable();
            $table->date('produced_on')->nullable();
            $table->json('description')->nullable();
            $table->json('media_alt')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->json('seo_title')->nullable();
            $table->json('seo_description')->nullable();
            $table->timestamps();

            $table->index(['status', 'published_at']);
            $table->index(['category_id', 'status']);
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('request_type', 30);
            $table->text('body');
            $table->foreignId('work_id')->nullable()->constrained()->nullOnDelete();
            $table->string('locale', 5);
            $table->ipAddress('ip')->nullable();
            $table->timestamp('read_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('works');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('experiences');
        Schema::dropIfExists('equipment');
        Schema::dropIfExists('tools');
        Schema::dropIfExists('skills');
        Schema::dropIfExists('profiles');
    }
};
