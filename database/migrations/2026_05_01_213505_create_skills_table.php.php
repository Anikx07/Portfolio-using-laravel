<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('category', [
                'Frontend',
                'Backend',
                'Database',
                'Cloud & Data Engineering',
                'Tools & Platforms',
                'Networking & Systems',
            ]);
            $table->unsignedTinyInteger('proficiency')->default(80); // 0-100 for progress bar
            $table->string('icon')->nullable();                      // devicon class or image path
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skills');
    }
};