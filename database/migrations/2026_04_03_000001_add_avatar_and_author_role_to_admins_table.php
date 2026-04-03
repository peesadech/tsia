<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update role enum to include 'author'
        DB::statement("ALTER TABLE admins MODIFY COLUMN role ENUM('super_admin','admin','editor','author') DEFAULT 'admin'");

        Schema::table('admins', function (Blueprint $table) {
            $table->string('avatar')->nullable()->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn('avatar');
        });

        DB::statement("ALTER TABLE admins MODIFY COLUMN role ENUM('super_admin','admin','editor') DEFAULT 'admin'");
    }
};
