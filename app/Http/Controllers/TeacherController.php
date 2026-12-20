<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Video;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\CourseProgress;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TeacherController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $school = $user->school;

        if (!$school) {
            abort(403, 'حسابك غير مرتبط بأي مدرسة حالياً. يرجى مراجعة مدير النظام.');
        }

        // Fetch courses assigned directly to this teacher
        $courses = $user->assignedCourses()
            ->with(['videos', 'quiz'])
            ->get();

        // Get progress for each course
        $progressList = CourseProgress::where('user_id', $user->id)
            ->get()
            ->keyBy('course_id');

        return view('teacher.dashboard', compact('courses', 'progressList'));
    }

    public function showCourse(Course $course)
    {
        $user = auth()->user();
        
        // Security check: ensure course is assigned to this teacher
        if (!$user->assignedCourses->contains($course->id)) {
            abort(403, 'غير مسموح لك بالوصول لهذا الكورس.');
        }

        $course->load(['videos' => fn ($query) => $query->where('stream_status', 'ready')]);

        // Get or create progress
        $progress = CourseProgress::firstOrCreate(
            ['user_id' => auth()->id(), 'course_id' => $course->id],
            ['completed_videos' => [], 'progress_percent' => 0]
        );

        $completedVideoIds = $progress->completed_videos ?? [];

        // Determine which video to play first (first uncompleted video, or first video)
        $currentVideo = $course->videos->first(function($video) use ($completedVideoIds) {
            return !in_array($video->id, $completedVideoIds);
        }) ?? $course->videos->first();

        if (request()->filled('video')) {
            $currentVideo = $course->videos->firstWhere('id', (int) request('video'));
            abort_unless($currentVideo, 404);
        }
        $bunnyEmbedUrl = $currentVideo?->bunny_video_id
            ? app(\App\Services\BunnyStream::class)->embedUrl($currentVideo) : null;

        return response()->view('teacher.course-view', compact('course', 'progress', 'completedVideoIds', 'currentVideo', 'bunnyEmbedUrl'))
            ->header('Cache-Control', 'private, no-store');
    }

    public function completeVideo(Request $request, Course $course, Video $video)
    {
        abort_unless($video->stream_status === 'ready', 409);
        $user = auth()->user();
        if (!$user->assignedCourses->contains($course->id) || $video->course_id !== $course->id) {
            abort(403);
        }

        $progress = CourseProgress::firstOrCreate(
            ['user_id' => auth()->id(), 'course_id' => $course->id],
            ['completed_videos' => [], 'progress_percent' => 0]
        );

        $completed = $progress->completed_videos ?? [];
        
        if ($request->boolean('completed')) {
            if (!in_array($video->id, $completed)) {
                $completed[] = $video->id;
            }
        } else {
            $completed = array_diff($completed, [$video->id]);
        }

        $progress->completed_videos = array_values($completed);
        
        // Calculate progress percentage
        $totalVideos = $course->videos()->where('stream_status', 'ready')->count();
        if ($totalVideos > 0) {
            $progress->progress_percent = round((count($completed) / $totalVideos) * 100);
        } else {
            $progress->progress_percent = 100;
        }

        // Automatic course completion if no quiz exists
        $hasQuiz = $course->quiz()->exists();
        if ($progress->progress_percent >= 100 && !$hasQuiz) {
            $progress->passed = true;
            
            // Generate certificate automatically
            Certificate::firstOrCreate([
                'user_id' => auth()->id(),
                'course_id' => $course->id
            ], [
                'issue_date' => now(),
                'hours' => $course->duration_hours,
                'certificate_code' => 'CERT-' . strtoupper(Str::random(10))
            ]);
        }

        $progress->save();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'progress_percent' => $progress->progress_percent,
                'passed' => $progress->passed
            ]);
        }

        return back()->with('success', 'تم تحديث حالة مشاهدة الفيديو.');
    }

    public function showQuiz(Course $course)
    {
        $user = auth()->user();
        if (!$user->assignedCourses->contains($course->id)) {
            abort(403);
        }

        $progress = CourseProgress::where('user_id', auth()->id())->where('course_id', $course->id)->first();
        
        if (!$progress || $progress->progress_percent < 100) {
            return redirect()->route('teacher.course', $course->id)
                ->with('error', 'يجب إكمال مشاهدة جميع الفيديوهات بنسبة 100% للبدء في الاختبار.');
        }

        $quiz = Quiz::where('course_id', $course->id)->first();

        if (!$quiz) {
            return redirect()->route('teacher.course', $course->id)
                ->with('error', 'هذا الكورس لا يحتوي على اختبار حالياً.');
        }

        // Check if already passed
        if ($progress->passed) {
            $certificate = Certificate::where('user_id', auth()->id())->where('course_id', $course->id)->first();
            return redirect()->route('teacher.course', $course->id)
                ->with('success', 'لقد اجتزت هذا الاختبار بالفعل بنجاح!')
                ->with('certificate', $certificate);
        }

        // Implement wrong answers retry logic
        $correctSessionKey = "quiz_correct_questions_" . auth()->id() . "_" . $course->id;
        $correctQuestionIds = session($correctSessionKey, []);

        // Fetch questions that the user has NOT answered correctly yet
        $questions = Question::where('quiz_id', $quiz->id)
            ->whereNotIn('id', $correctQuestionIds)
            ->get();

        // If for some reason there are no questions, pass immediately
        if ($questions->isEmpty() && Question::where('quiz_id', $quiz->id)->count() > 0) {
            session()->forget($correctSessionKey);
            $progress->passed = true;
            $progress->score = 100;
            $progress->save();

            $certificate = Certificate::firstOrCreate([
                'user_id' => auth()->id(),
                'course_id' => $course->id
            ], [
                'issue_date' => now(),
                'hours' => $course->duration_hours,
                'certificate_code' => 'CERT-' . strtoupper(Str::random(10))
            ]);

            return redirect()->route('teacher.course', $course->id)->with('success', 'أحسنت! لقد اجتزت الكورس بنجاح.');
        }

        $isRetry = !empty($correctQuestionIds);
        $totalQuestionsCount = Question::where('quiz_id', $quiz->id)->count();

        return view('teacher.quiz', compact('course', 'quiz', 'questions', 'isRetry', 'totalQuestionsCount', 'correctQuestionIds'));
    }

    public function submitQuiz(Request $request, Course $course)
    {
        $user = auth()->user();
        if (!$user->assignedCourses->contains($course->id)) {
            abort(403);
        }

        $quiz = Quiz::where('course_id', $course->id)->first();
        if (!$quiz) {
            abort(404);
        }

        $progress = CourseProgress::where('user_id', auth()->id())->where('course_id', $course->id)->first();
        if (!$progress) {
            abort(403);
        }

        $answers = $request->input('answers', []);
        $correctSessionKey = "quiz_correct_questions_" . auth()->id() . "_" . $course->id;
        $correctQuestionIds = session($correctSessionKey, []);

        // Load all questions in this quiz
        $allQuestions = Question::where('quiz_id', $quiz->id)->get();
        $totalQuestionsCount = $allQuestions->count();

        if ($totalQuestionsCount === 0) {
            return redirect()->route('teacher.course', $course->id);
        }

        // Loop through submitted answers and grade them
        foreach ($answers as $questionId => $answerVal) {
            $question = Question::find($questionId);
            if ($question && $question->correct_answer === $answerVal) {
                if (!in_array($questionId, $correctQuestionIds)) {
                    $correctQuestionIds[] = (int)$questionId;
                }
            }
        }

        // Save updated correct question list to session
        session([$correctSessionKey => $correctQuestionIds]);

        // Calculate score based on total questions in the quiz
        $correctCount = count($correctQuestionIds);
        $scorePercent = round(($correctCount / $totalQuestionsCount) * 100);

        if ($scorePercent >= 70) {
            // Pass!
            $progress->passed = true;
            $progress->score = $scorePercent;
            $progress->save();

            // Clear session key
            session()->forget($correctSessionKey);

            // Generate Certificate
            $certificate = Certificate::firstOrCreate([
                'user_id' => auth()->id(),
                'course_id' => $course->id
            ], [
                'issue_date' => now(),
                'hours' => $course->duration_hours,
                'certificate_code' => 'CERT-' . strtoupper(Str::random(10))
            ]);

            return redirect()->route('teacher.course', $course->id)
                ->with('success', 'تهانينا! لقد اجتزت الاختبار بنسبة ' . $scorePercent . '% وحصلت على الشهادة بنجاح.');
        } else {
            // Fail!
            $progress->score = $scorePercent;
            $progress->save();

            return redirect()->route('teacher.quiz', $course->id)
                ->with('error', 'لم تجتز الاختبار بعد. درجتك الحالية هي ' . $scorePercent . '%. تم عرض الأسئلة التي أخطأت فيها فقط لإعادة المحاولة.');
        }
    }

    public function viewCertificate(Certificate $certificate)
    {
        $user = auth()->user();

        // Security check: Teacher owns it, or School Admin manages the teacher, or Super Admin
        if ($user->isTeacher() && $certificate->user_id !== $user->id) {
            abort(403);
        }

        if ($user->isSchoolAdmin() && $certificate->user->school_id !== $user->school_id) {
            abort(403);
        }

        $certificate->load(['user.school', 'course']);

        return view('teacher.certificate', compact('certificate'));
    }

    public function verifyCertificatePublic($code)
    {
        $certificate = Certificate::where('certificate_code', $code)
            ->with(['user.school', 'course.trainer'])
            ->first();

        if (!$certificate) {
            abort(404, 'الشهادة المطلوبة غير صالحة أو غير مسجلة في نظامنا.');
        }

        $certificate->load(['user.school', 'course']);
        $isPublicVerify = true;

        return view('teacher.certificate', compact('certificate', 'isPublicVerify'));
    }
}
