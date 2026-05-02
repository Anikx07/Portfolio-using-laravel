<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');                        // short summary (card view)
            $table->longText('full_description')->nullable();   // detail page
            $table->foreignId('category_id')
                  ->constrained('categories')
                  ->restrictOnDelete();
            $table->json('technologies_used')->nullable();      // ["Laravel","MySQL","Vue"]
            $table->enum('project_type', [
                'Application',
                'Web Development',
                'Publication',
                'Others',
            ])->default('Web Development');
            $table->string('project_url')->nullable();
            $table->string('github_url')->nullable();
            $table->string('thumbnail_image')->nullable();
            $table->json('gallery_images')->nullable();         // array of image paths
            $table->enum('status', ['published', 'draft'])->default('draft');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_featured')->default(false);     // show on homepage
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolios');
    }
};