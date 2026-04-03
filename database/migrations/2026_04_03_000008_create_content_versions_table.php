<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_versions', function (Blueprint $table) {
            $table->id();
            $table->string('versionable_type'); // Post, PageSection, etc.
            $table->unsignedBigInteger('versionable_id');
            $table->foreignId('admin_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->string('field_name');
            $table->longText('old_value')->nullable();
            $table->longText('new_value')->nullable();
            $table->string('reason')->nullable();
            $table->timestamps();

            $table->index(['versionable_type', 'versionable_id'], 'content_versions_versionable_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_versions');
    }
};
