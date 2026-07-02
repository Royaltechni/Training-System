<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;

class SchoolAdminController extends Controller
{
    public function dashboard()
    {
        $schoolId = auth()->user()->school_id;

        if (!$schoolId) {
            abort(403, 'هذا الحساب غير مرتبط بأي مدرسة.');
        }

        $school = School::with('allowedCourses')->find($schoolId);
        
        $search = request('search');
        $sortBy = request('sort_by', 'id');
        $sortOrder = request('sort_order', 'desc');
        $perPage = request('per_page', 10);

        $allowedSorts = ['id', 'name', 'email'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'id';
        }
        if (!in_array($sortOrder, ['asc', 'desc'])) {
            $sortOrder = 'desc';
        }

        $query = User::where('school_id', $schoolId)
            ->where('role', 'teacher')
            ->with(['progress.course', 'certificates']);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $query->orderBy($sortBy, $sortOrder);
        $teachers = $query->paginate($perPage)->withQueryString();

        $teachersCount = User::where('school_id', $schoolId)->where('role', 'teacher')->count();
        $certificatesCount = \App\Models\Certificate::whereHas('user', function($q) use ($schoolId) {
            $q->where('school_id', $schoolId)->where('role', 'teacher');
        })->count();

        return view('school.dashboard', compact('school', 'teachers', 'teachersCount', 'certificatesCount'));
    }

    public function teacherDetails(User $teacher)
    {
        // Security check: ensure teacher belongs to the admin's school
        if ($teacher->school_id !== auth()->user()->school_id || $teacher->role !== 'teacher') {
            abort(403, 'غير مصرح لك باستعراض بيانات هذا المعلم.');
        }

        $teacher->load(['progress.course', 'certificates.course']);

        return view('school.teacher-details', compact('teacher'));
    }

    public function assignCourses(Request $request, User $teacher)
    {
        // Security check: ensure teacher belongs to the admin's school
        if ($teacher->school_id !== auth()->user()->school_id || $teacher->role !== 'teacher') {
            abort(403, 'غير مصرح لك بتعديل بيانات هذا المعلم.');
        }

        $request->validate([
            'course_ids' => 'nullable|array',
            'course_ids.*' => 'exists:courses,id',
        ]);

        // Get only the courses allowed for the admin's school to ensure security
        $schoolCourses = auth()->user()->school->allowedCourses->pluck('id')->toArray();
        
        // Filter the requested course_ids to ensure they only contain school's allowed courses
        $validCourseIds = array_intersect($request->input('course_ids', []), $schoolCourses);

        $teacher->assignedCourses()->sync($validCourseIds);

        return back()->with('success', 'تم تحديث الدورات المخصصة للمعلم بنجاح.');
    }
}
