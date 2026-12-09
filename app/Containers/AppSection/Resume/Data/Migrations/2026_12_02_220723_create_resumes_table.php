<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        Schema::create('resumes', static function (Blueprint $table) {
            $table->id();
            $table->string('title'); $table->string('organization')->nullable(); $table->string('type')->default('experience');
            $table->text('description')->nullable(); $table->date('start_date')->nullable(); $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(false); $table->boolean('is_published')->default(true); $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resumes');
    }
};
