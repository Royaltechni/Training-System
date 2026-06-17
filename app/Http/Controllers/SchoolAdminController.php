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
        
        // Fetch all teachers in this school
        $teachers = User::where('school_id', $schoolId)
            ->where('role', 'teacher')
            ->with(['progress.course', 'certificates'])
            ->get();

        // Calculate some stats
        $teachersCount = $teachers->count();
        $certificatesCount = $teachers->sum(function($teacher) {
            return $teacher->certificates->count();
        });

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
}
