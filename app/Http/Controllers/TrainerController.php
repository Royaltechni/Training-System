<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Video;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class TrainerController extends Controller
{
    public function dashboard()
    {
        $courses = Course::with(['videos', 'quiz.questions'])
            ->where('trainer_id', auth()->id())
            ->get();

        return view('trainer.dashboard', compact('courses'));
    }

    public function storeCourse(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'details' => 'nullable|string',
            'duration_hours' => 'required|integer|min:1',
        ]);

        $data['trainer_id'] = auth()->id();

        Course::create($data);

        return back()->with('success', 'تم إنشاء الدورة التدريبية بنجاح.');
    }

    public function editCourse(Course $course)
    {
        if ($course->trainer_id !== auth()->id()) {
            abort(403, 'غير مصرح لك بتعديل هذا الكورس.');
        }

        $course->load(['videos', 'quiz.questions']);
        return view('trainer.courses-edit', compact('course'));
    }

    public function updateCourse(Request $request, Course $course)
    {
        if ($course->trainer_id !== auth()->id()) {
            abort(403);
        }

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'details' => 'nullable|string',
            'duration_hours' => 'required|integer|min:1',
        ]);

        $course->update($data);

        return redirect()->route('trainer.dashboard')->with('success', 'تم تحديث الدورة بنجاح.');
    }

    // Videos Management
    public function storeVideo(Request $request, Course $course)
    {
        if ($course->trainer_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'video_type' => 'required|in:url,file',
            'video_url' => 'nullable|required_if:video_type,url|url',
            'video_file' => 'nullable|required_if:video_type,file|file|mimes:mp4,mov,ogg,qt|max:50000', // max 50MB
            'duration_seconds' => 'required|integer|min:1',
            'sort_order' => 'nullable|integer',
        ]);

        $videoPath = '';

        if ($request->video_type === 'file' && $request->hasFile('video_file')) {
            $file = $request->file('video_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            
            // Save inside public/uploads/videos directly for easy local display
            $destinationPath = public_path('uploads/videos');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $fileName);
            $videoPath = '/uploads/videos/' . $fileName;
        } else {
            $videoPath = $request->video_url;
        }

        Video::create([
            'course_id' => $course->id,
            'title' => $request->title,
            'video_path' => $videoPath,
            'duration_seconds' => $request->duration_seconds,
            'sort_order' => $request->sort_order ?? ($course->videos()->count() + 1),
        ]);

        return back()->with('success', 'تم إضافة الفيديو بنجاح.');
    }

    public function deleteVideo(Video $video)
    {
        if ($video->course->trainer_id !== auth()->id()) {
            abort(403);
        }

        // Delete physical file if exists locally
        if ($video->bunny_video_id) {
            abort_unless((string) $video->bunny_library_id === (string) config('bunny.library_id'), 409);
            app(\App\Services\BunnyStream::class)->request('DELETE', '/'.$video->bunny_video_id);
        }

        if (strpos($video->video_path, '/uploads/videos/') === 0) {
            $filePath = public_path($video->video_path);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }

        $video->delete();
        return back()->with('success', 'تم حذف الفيديو بنجاح.');
    }

    // Quiz Management
    public function storeQuiz(Request $request, Course $course)
    {
        if ($course->trainer_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'passing_percentage' => 'required|integer|min:10|max:100',
        ]);

        Quiz::updateOrCreate(
            ['course_id' => $course->id],
            ['passing_percentage' => $request->passing_percentage]
        );

        return back()->with('success', 'تم حفظ إعدادات الاختبار بنجاح.');
    }

    public function storeQuestion(Request $request, Quiz $quiz)
    {
        if ($quiz->course->trainer_id !== auth()->id()) {
            abort(403);
        }

        $rules = [
            'question_text' => 'required|string',
            'type' => 'required|in:multiple_choice,true_false',
            'correct_answer' => 'required|string',
        ];

        if ($request->type === 'multiple_choice') {
            $rules['options'] = 'required|array|min:2';
            $rules['options.*'] = 'required|string';
        }

        $request->validate($rules);

        $options = null;
        if ($request->type === 'multiple_choice') {
            $options = $request->options;
        } else {
            $options = ['صح', 'خطأ'];
        }

        Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => $request->question_text,
            'type' => $request->type,
            'options' => $options,
            'correct_answer' => $request->correct_answer,
        ]);

        return back()->with('success', 'تم إضافة السؤال بنجاح.');
    }

    public function deleteQuestion(Question $question)
    {
        if ($question->quiz->course->trainer_id !== auth()->id()) {
            abort(403);
        }

        $question->delete();
        return back()->with('success', 'تم حذف السؤال بنجاح.');
    }
}
