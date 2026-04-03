<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_sections', function (Blueprint $table) {
            $table->id();
            $table->string('section_key')->unique(); // e.g. homepage_hero, main_banner, highlight, featured, cta
            $table->json('title')->nullable(); // translatable
            $table->json('headline')->nullable(); // translatable
            $table->json('subheadline')->nullable(); // translatable
            $table->json('badge_text')->nullable(); // translatable
            $table->string('background_image')->nullable();
            $table->json('cta_button_1_text')->nullable(); // translatable
            $table->string('cta_button_1_link')->nullable();
            $table->json('cta_button_2_text')->nullable(); // translatable
            $table->string('cta_button_2_link')->nullable();
            $table->string('link')->nullable();
            $table->json('content')->nullable(); // translatable, extra content
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->foreignId('updated_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_sections');
    }
};
