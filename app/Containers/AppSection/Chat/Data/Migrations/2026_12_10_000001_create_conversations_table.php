<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        Schema::create('conversations', static function (Blueprint $table): void {
            $table->id();
            $table->foreignId('participant_one_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('participant_two_id')->constrained('users')->restrictOnDelete();
            $table->timestamp('last_message_at')->nullable()->index();
            $table->timestamps();
            $table->unique(['participant_one_id', 'participant_two_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
