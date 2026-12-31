<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('title_id');
            $table->string('category');
            $table->string('status');
            $table->string('development_status')->default('In development');
            $table->text('summary');
            $table->text('summary_id');
            $table->longText('description')->nullable();
            $table->longText('description_id')->nullable();
            $table->json('tech')->nullable();
            $table->json('features')->nullable();
            $table->json('features_id')->nullable();
            $table->json('screenshots')->nullable();
            $table->string('github_url')->nullable();
            $table->boolean('featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
