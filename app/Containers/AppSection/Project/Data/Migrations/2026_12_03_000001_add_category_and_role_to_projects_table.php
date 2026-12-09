<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        Schema::table('projects', static function (Blueprint $table) {
            $table->string('category', 120)->nullable()->after('summary');
            $table->string('role', 120)->nullable()->after('category');
        });
    }

    public function down(): void
    {
        Schema::table('projects', static function (Blueprint $table) {
            $table->dropColumn(['category', 'role']);
        });
    }
};
