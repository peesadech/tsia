<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Convert text/string columns to JSON for spatie/laravel-translatable support.
     * JSON format: {"en": "English text", "th": "ข้อความภาษาไทย"}
     */
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->json('title')->change();
            $table->json('short_description')->nullable()->change();
            $table->json('content')->nullable()->change();
            $table->json('meta_title')->nullable()->change();
            $table->json('meta_description')->nullable()->change();
        });

        Schema::table('illustrators', function (Blueprint $table) {
            $table->json('name')->change();
            $table->json('title')->nullable()->change();
            $table->json('short_bio')->nullable()->change();
            $table->json('full_bio')->nullable()->change();
        });

        Schema::table('illustrator_works', function (Blueprint $table) {
            $table->json('title')->change();
            $table->json('short_description')->nullable()->change();
            $table->json('description')->nullable()->change();
        });

        Schema::table('banners', function (Blueprint $table) {
            $table->json('title')->nullable()->change();
            $table->json('subtitle')->nullable()->change();
            $table->json('button_text')->nullable()->change();
        });

        Schema::table('site_settings', function (Blueprint $table) {
            $table->json('site_name')->change();
            $table->json('site_description')->nullable()->change();
            $table->json('meta_title')->nullable()->change();
            $table->json('meta_description')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Revert JSON columns back to their original string/text types.
     */
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->string('title')->change();
            $table->text('short_description')->nullable()->change();
            $table->longText('content')->nullable()->change();
            $table->string('meta_title')->nullable()->change();
            $table->text('meta_description')->nullable()->change();
        });

        Schema::table('illustrators', function (Blueprint $table) {
            $table->string('name')->change();
            $table->string('title')->nullable()->change();
            $table->text('short_bio')->nullable()->change();
            $table->longText('full_bio')->nullable()->change();
        });

        Schema::table('illustrator_works', function (Blueprint $table) {
            $table->string('title')->change();
            $table->text('short_description')->nullable()->change();
            $table->longText('description')->nullable()->change();
        });

        Schema::table('banners', function (Blueprint $table) {
            $table->string('title')->nullable()->change();
            $table->string('subtitle')->nullable()->change();
            $table->string('button_text')->nullable()->change();
        });

        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('site_name')->change();
            $table->text('site_description')->nullable()->change();
            $table->string('meta_title')->nullable()->change();
            $table->text('meta_description')->nullable()->change();
        });
    }
};
