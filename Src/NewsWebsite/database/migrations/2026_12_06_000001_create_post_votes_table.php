<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('post_votes')) {
            Schema::create('post_votes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('post_id')->constrained('posts')->cascadeOnDelete();
                $table->tinyInteger('vote');
                $table->timestamps();

                $table->unique(['user_id', 'post_id']);
                $table->index(['post_id', 'vote']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('post_votes');
    }
};
