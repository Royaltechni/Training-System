<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\School;
use App\Models\Course;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $schoolsCount = School::count();
        $trainersCount = User::where('role', 'trainer')->count();
        $teachersCount = User::where('role', 'teacher')->count();
        $coursesCount = Course::count();
        
        $recentUsers = User::orderBy('id', 'desc')->take(5)->get();
        $recentCourses = Course::with('trainer')->orderBy('id', 'desc')->take(5)->get();

        return view('admin.dashboard', compact(
            'schoolsCount', 
            'trainersCount', 
            'teachersCount', 
            'coursesCount',
            'recentUsers',
            'recentCourses'
        ));
    }

    // Schools Management
    public function schools()
    {
        $schools = School::withCount(['users' => function($q) {
            $q->where('role', 'teacher');
        }])->get();
        return view('admin.schools', compact('schools'));
    }

    public function storeSchool(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:schools,email',
        ]);

        School::create($data);

        return back()->with('success', 'تم إضافة المدرسة بنجاح.');
    }

    public function editSchool(School $school)
    {
        return view('admin.schools-edit', compact('school'));
    }

    public function updateSchool(Request $request, School $school)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:schools,email,' . $school->id,
        ]);

        $school->update($data);

        return redirect()->route('admin.schools')->with('success', 'تم تحديث بيانات المدرسة بنجاح.');
    }

    public function deleteSchool(School $school)
    {
        $school->delete();
        return back()->with('success', 'تم حذف المدرسة وجميع الحسابات المرتبطة بها بنجاح.');
    }

    // Users Management
    public function users()
    {
        $users = User::with('school')->get();
        $schools = School::all();
        return view('admin.users', compact('users', 'schools'));
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:super_admin,trainer,school_admin,teacher',
            'school_id' => 'nullable|required_if:role,teacher,school_admin|exists:schools,id',
        ]);

        $data['password'] = Hash::make($data['password']);
        
        // If trainer or super admin, make sure school_id is null
        if (in_array($data['role'], ['super_admin', 'trainer'])) {
            $data['school_id'] = null;
        }

        User::create($data);

        return back()->with('success', 'تم إنشاء الحساب بنجاح.');
    }

    public function editUser(User $user)
    {
        $schools = School::all();
        return view('admin.users-edit', compact('user', 'schools'));
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:super_admin,trainer,school_admin,teacher',
            'school_id' => 'nullable|required_if:role,teacher,school_admin|exists:schools,id',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        if (in_array($data['role'], ['super_admin', 'trainer'])) {
            $data['school_id'] = null;
        }

        $user->update($data);

        return redirect()->route('admin.users')->with('success', 'تم تحديث حساب المستخدم بنجاح.');
    }

    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'لا يمكنك حذف حسابك الحالي.');
        }

        $user->delete();
        return back()->with('success', 'تم حذف حساب المستخدم بنجاح.');
    }

    // Courses Assignment & Visibility
    public function courses()
    {
        $courses = Course::with('trainer', 'schools')->get();
        $schools = School::all();
        return view('admin.courses', compact('courses', 'schools'));
    }

    public function assignCourse(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'school_id' => 'required|exists:schools,id',
        ]);

        $school = School::find($request->school_id);
        $school->allowedCourses()->syncWithoutDetaching([$request->course_id]);

        return back()->with('success', 'تم إتاحة الكورس للمدرسة بنجاح.');
    }

    public function unassignCourse(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'school_id' => 'required|exists:schools,id',
        ]);

        $school = School::find($request->school_id);
        $school->allowedCourses()->detach($request->course_id);

        return back()->with('success', 'تم إلغاء إتاحة الكورس للمدرسة بنجاح.');
    }

    // Dynamic Permissions management
    public function permissions()
    {
        $permissions = Permission::all();
        return view('admin.permissions', compact('permissions'));
    }

    public function togglePermission(Request $request)
    {
        $request->validate([
            'permission_id' => 'required|exists:permissions,id',
        ]);

        $perm = Permission::find($request->permission_id);
        $perm->is_enabled = !$perm->is_enabled;
        $perm->save();

        return back()->with('success', 'تم تعديل الصلاحية بنجاح.');
    }
}
