<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Courses Table
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->text('details')->nullable();
            $table->integer('duration_hours')->default(1);
            $table->foreignId('trainer_id')->constrained('users')->onDelete('cascade');
            $table->string('image_path')->nullable();
            $table->timestamps();
        });

        // 2. School-Course Pivot Table (Allowed courses per school)
        Schema::create('school_course', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->onDelete('cascade');
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->timestamps();
        });

        // 3. Videos Table
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->string('title');
            $table->string('video_path'); // File path or URL
            $table->integer('duration_seconds')->default(0);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 4. Quizzes Table
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->unique()->constrained('courses')->onDelete('cascade');
            $table->integer('passing_percentage')->default(70);
            $table->timestamps();
        });

        // 5. Questions Table
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained('quizzes')->onDelete('cascade');
            $table->text('question_text');
            $table->string('type'); // multiple_choice, true_false
            $table->json('options')->nullable(); // For multiple choice choices
            $table->string('correct_answer');
            $table->timestamps();
        });

        // 6. Course Progress Table
        Schema::create('course_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->json('completed_videos')->nullable(); // JSON array of video IDs watched
            $table->integer('progress_percent')->default(0);
            $table->boolean('passed')->default(false);
            $table->integer('score')->nullable();
            $table->timestamps();
        });

        // 7. Certificates Table
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->date('issue_date');
            $table->integer('hours');
            $table->string('certificate_code')->unique();
            $table->timestamps();
        });

        // 8. Role Permissions Table
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('role'); // super_admin, trainer, school_admin, teacher
            $table->string('permission_name');
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('course_progress');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('quizzes');
        Schema::dropIfExists('videos');
        Schema::dropIfExists('school_course');
        Schema::dropIfExists('courses');
    }
};
