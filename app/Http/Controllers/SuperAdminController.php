<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\School;
use App\Models\Course;
use App\Models\Permission;
use App\Models\CourseInquiry;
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
        $search = request('search');
        $sortBy = request('sort_by', 'id');
        $sortOrder = request('sort_order', 'desc');
        $perPage = request('per_page', 10);

        $allowedSorts = ['id', 'name', 'email', 'users_count'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'id';
        }
        if (!in_array($sortOrder, ['asc', 'desc'])) {
            $sortOrder = 'desc';
        }

        $query = School::withCount(['users' => function($q) {
            $q->where('role', 'teacher');
        }]);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($sortBy === 'users_count') {
            $query->orderBy('users_count', $sortOrder);
        } else {
            $query->orderBy($sortBy, $sortOrder);
        }

        $schools = $query->paginate($perPage)->withQueryString();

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
        $search = request('search');
        $sortBy = request('sort_by', 'id');
        $sortOrder = request('sort_order', 'desc');
        $perPage = request('per_page', 10);

        $allowedSorts = ['id', 'name', 'email', 'role'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'id';
        }
        if (!in_array($sortOrder, ['asc', 'desc'])) {
            $sortOrder = 'desc';
        }

        $query = User::with('school');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('role', 'like', "%{$search}%");
            });
        }

        $query->orderBy($sortBy, $sortOrder);
        $users = $query->paginate($perPage)->withQueryString();

        $schools = School::with('allowedCourses')->get();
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
            'course_ids' => 'nullable|array',
            'course_ids.*' => 'exists:courses,id',
        ]);

        $data['password'] = Hash::make($data['password']);
        
        // If trainer or super admin, make sure school_id is null
        if (in_array($data['role'], ['super_admin', 'trainer'])) {
            $data['school_id'] = null;
        }

        $user = User::create($data);

        if ($user->role === 'teacher') {
            $user->assignedCourses()->sync($request->input('course_ids', []));
        }

        return back()->with('success', 'تم إنشاء الحساب بنجاح.');
    }

    public function editUser(User $user)
    {
        $schools = School::with('allowedCourses')->get();
        $user->load('assignedCourses');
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
            'course_ids' => 'nullable|array',
            'course_ids.*' => 'exists:courses,id',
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

        if ($user->role === 'teacher') {
            $user->assignedCourses()->sync($request->input('course_ids', []));
        } else {
            $user->assignedCourses()->detach();
        }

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
        $search = request('search');
        $sortBy = request('sort_by', 'id');
        $sortOrder = request('sort_order', 'desc');
        $perPage = request('per_page', 10);

        $allowedSorts = ['id', 'title', 'duration_hours'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'id';
        }
        if (!in_array($sortOrder, ['asc', 'desc'])) {
            $sortOrder = 'desc';
        }

        $query = Course::with('trainer', 'schools');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $query->orderBy($sortBy, $sortOrder);
        $courses = $query->paginate($perPage)->withQueryString();

        $schools = School::all();
        return view('admin.courses', compact('courses', 'schools'));
    }

    public function assignCourse(Request $request)
    {
        $request->validate([
            'course_ids' => 'required|array',
            'course_ids.*' => 'exists:courses,id',
            'school_id' => 'required|exists:schools,id',
        ]);

        $school = School::find($request->school_id);
        $school->allowedCourses()->syncWithoutDetaching($request->course_ids);

        return back()->with('success', 'تم إتاحة الكورسات المحددة للمدرسة بنجاح.');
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

    public function brandingSettings()
    {
        $logo = \App\Models\Setting::get('logo_path', '/uploads/logo.png');
        $colors = \App\Models\Setting::get('theme_colors');
        return view('admin.branding', compact('logo', 'colors'));
    }

    public function storeBrandingSettings(Request $request)
    {
        $request->validate([
            'logo' => 'nullable|image|max:5000',
            'theme_option' => 'required|in:1,2,3'
        ]);

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $file->move(public_path('uploads'), 'logo.png');
            \App\Models\Setting::set('logo_path', '/uploads/logo.png');
        }

        // Palette presets
        $palettes = [
            '1' => [
                'primary' => '#5B4CF0',
                'primary_hover' => '#493adb',
                'sidebar_bg' => '#ffffff',
                'header_bg' => '#ffffff'
            ],
            '2' => [
                'primary' => '#2563EB',
                'primary_hover' => '#1d4ed8',
                'sidebar_bg' => '#ffffff',
                'header_bg' => '#ffffff'
            ],
            '3' => [
                'primary' => '#059669',
                'primary_hover' => '#047857',
                'sidebar_bg' => '#ffffff',
                'header_bg' => '#ffffff'
            ]
        ];

        \App\Models\Setting::set('theme_colors', $palettes[$request->theme_option]);

        return back()->with('success', 'تم حفظ إعدادات المظهر بنجاح.');
    }

    public function certificateSettings()
    {
        $bg = \App\Models\Setting::get('certificate_bg');
        $title_ar = \App\Models\Setting::get('certificate_title_ar', 'شهادة إتمام برنامج تدريبي');
        $title_en = \App\Models\Setting::get('certificate_title_en', 'Certificate of Course Completion');
        $body_ar = \App\Models\Setting::get('certificate_body_ar');
        $body_en = \App\Models\Setting::get('certificate_body_en');
        
        return view('admin.certificate-settings', compact('bg', 'title_ar', 'title_en', 'body_ar', 'body_en'));
    }

    public function storeCertificateSettings(Request $request)
    {
        $request->validate([
            'certificate_bg' => 'nullable|image|max:10000',
            'title_ar' => 'required|string',
            'title_en' => 'required|string',
            'body_ar' => 'required|string',
            'body_en' => 'required|string',
        ]);

        if ($request->hasFile('certificate_bg')) {
            $file = $request->file('certificate_bg');
            $file->move(public_path('uploads'), 'certificate_bg.png');
            \App\Models\Setting::set('certificate_bg', '/uploads/certificate_bg.png');
        }

        \App\Models\Setting::set('certificate_title_ar', $request->title_ar);
        \App\Models\Setting::set('certificate_title_en', $request->title_en);
        \App\Models\Setting::set('certificate_body_ar', $request->body_ar);
        \App\Models\Setting::set('certificate_body_en', $request->body_en);

        return back()->with('success', 'تم حفظ إعدادات الشهادة بنجاح.');
    }

    // Inquiries Management
    public function inquiries(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $sortBy = $request->input('sort_by', 'id');
        $sortOrder = $request->input('sort_order', 'desc');
        $perPage = $request->input('per_page', 10);

        $allowedSorts = ['id', 'name', 'email', 'phone', 'course_title', 'status', 'created_at'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'id';
        }
        if (!in_array($sortOrder, ['asc', 'desc'])) {
            $sortOrder = 'desc';
        }

        $query = CourseInquiry::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('course_title', 'like', "%{$search}%")
                  ->orWhere('school_name', 'like', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        $inquiries = $query->orderBy($sortBy, $sortOrder)
                           ->paginate($perPage)
                           ->withQueryString();

        $newCount = CourseInquiry::where('status', 'جديد')->count();
        $contactedCount = CourseInquiry::where('status', 'تم التواصل')->count();

        return view('admin.inquiries', compact('inquiries', 'newCount', 'contactedCount'));
    }

    public function toggleInquiryStatus(CourseInquiry $inquiry)
    {
        $inquiry->status = ($inquiry->status === 'جديد') ? 'تم التواصل' : 'جديد';
        $inquiry->save();

        return back()->with('success', 'تم تحديث حالة الطلب بنجاح.');
    }

    public function deleteInquiry(CourseInquiry $inquiry)
    {
        $inquiry->delete();
        return back()->with('success', 'تم حذف طلب الاشتراك بنجاح.');
    }
}
