<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('organization')->nullable();
            $table->text('description')->nullable();
            $table->enum('type', [
                'Academic',
                'Freelance',
                'Hardware / Arduino',
                'Networking',
                'Cloud Computing',
                'Other',
            ])->default('Academic');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();        // null = present
            $table->boolean('is_current')->default(false);
            $table->json('technologies')->nullable();
            $table->string('link')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};