<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $table->string('bunny_video_id')->nullable()->unique();
            $table->string('bunny_library_id')->nullable();
            $table->string('stream_status')->default('ready');
        });
    }

    public function down(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $table->dropUnique(['bunny_video_id']);
            $table->dropColumn(['bunny_video_id', 'bunny_library_id', 'stream_status']);
        });
    }
};
