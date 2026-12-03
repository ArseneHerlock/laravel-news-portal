<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->double('hot_score')->default(0)->after('views_count')->index();
            $table->double('quality_score')->default(0)->after('hot_score')->index();
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex(['hot_score']);
            $table->dropIndex(['quality_score']);
            $table->dropColumn(['hot_score', 'quality_score']);
        });
    }
};
