@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto animate-fadeIn">
    <div class="bg-slate-800/50 border border-slate-700/50 rounded-3xl p-8 shadow-xl">
        <div class="flex items-center space-x-3 space-x-reverse mb-6">
            <a href="{{ route('admin.users') }}" class="p-2 bg-slate-700/50 hover:bg-slate-700 text-slate-300 rounded-xl transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <h3 class="text-xl font-bold text-white">تعديل بيانات الحساب</h3>
        </div>

        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-5">
            @csrf
            
            <div>
                <label for="name" class="block text-xs font-semibold text-slate-400 mb-2">اسم المستخدم</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                    class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150">
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-400 mb-2">البريد الإلكتروني</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                    class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150 text-left" dir="ltr">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-400 mb-2">كلمة المرور (اتركها فارغة لعدم التغيير)</label>
                <input type="password" name="password" id="password" placeholder="••••••••"
                    class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150 text-left" dir="ltr">
            </div>

            <div>
                <label for="role" class="block text-xs font-semibold text-slate-400 mb-2">الدور الوظيفي</label>
                <select name="role" id="role" required onchange="toggleSchoolField()"
                    class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150">
                    <option value="teacher" {{ $user->role === 'teacher' ? 'selected' : '' }}>معلم (Teacher)</option>
                    <option value="school_admin" {{ $user->role === 'school_admin' ? 'selected' : '' }}>مدير مدرسة (School Admin)</option>
                    <option value="trainer" {{ $user->role === 'trainer' ? 'selected' : '' }}>مدرب (Trainer)</option>
                    <option value="super_admin" {{ $user->role === 'super_admin' ? 'selected' : '' }}>مدير نظام (Super Admin)</option>
                </select>
            </div>

            <!-- School selection - conditionally visible -->
            <div id="school-container">
                <label for="school_id" class="block text-xs font-semibold text-slate-400 mb-2">المدرسة التابع لها</label>
                <select name="school_id" id="school_id"
                    class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150">
                    <option value="">— اختر المدرسة —</option>
                    @foreach($schools as $school)
                        <option value="{{ $school->id }}" {{ $user->school_id === $school->id ? 'selected' : '' }}>{{ $school->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Courses selection - conditionally visible for teacher -->
            <div id="courses-container" class="space-y-3 hidden">
                <label class="block text-xs font-semibold text-slate-400 mb-2">الدورات التدريبية المخصصة للمعلم</label>
                <div class="flex items-center mb-1 px-1">
                    <input type="checkbox" id="select_all_teacher_courses" class="ml-2 w-4 h-4 rounded text-primary-600 focus:ring-primary-500 border-slate-850 bg-slate-950/50">
                    <label for="select_all_teacher_courses" class="text-xs font-semibold text-slate-450 select-none cursor-pointer">تحديد الكل</label>
                </div>
                <div id="teacher-courses-list" class="max-h-60 overflow-y-auto space-y-2 border border-slate-800 rounded-2xl p-4 bg-slate-950/50 shadow-inner">
                    <!-- Checkboxes will be populated dynamically -->
                </div>
            </div>

            <div class="flex items-center space-x-3 space-x-reverse pt-4">
                <button type="submit" class="flex-1 py-3.5 bg-primary-600 hover:bg-primary-500 text-white rounded-2xl font-bold text-sm shadow-lg shadow-primary-600/30 transition duration-150">
                    تحديث البيانات
                </button>
                <a href="{{ route('admin.users') }}" class="px-6 py-3.5 bg-slate-700/50 hover:bg-slate-700 text-slate-300 rounded-2xl font-semibold text-sm transition">
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    // Map of school ID to its allowed courses
    const schoolCoursesMap = {
        @foreach($schools as $school)
            "{{ $school->id }}": [
                @foreach($school->allowedCourses as $c)
                    { id: {{ $c->id }}, title: "{{ addslashes($c->title) }}" },
                @endforeach
            ],
        @endforeach
    };

    // Pre-assigned course IDs for this teacher
    const assignedCourseIds = @json($user->assignedCourses->pluck('id')->toArray());

    function toggleSchoolField() {
        const role = document.getElementById('role').value;
        const container = document.getElementById('school-container');
        const schoolSelect = document.getElementById('school_id');
        
        if (role === 'teacher' || role === 'school_admin') {
            container.style.display = 'block';
            schoolSelect.required = true;
        } else {
            container.style.display = 'none';
            schoolSelect.required = false;
            schoolSelect.value = '';
        }
        
        updateTeacherCourses();
    }

    function updateTeacherCourses() {
        const role = document.getElementById('role').value;
        const schoolId = document.getElementById('school_id').value;
        const coursesContainer = document.getElementById('courses-container');
        const coursesList = document.getElementById('teacher-courses-list');
        
        if (role === 'teacher' && schoolId) {
            coursesContainer.classList.remove('hidden');
            coursesList.innerHTML = '';
            
            const courses = schoolCoursesMap[schoolId] || [];
            
            if (courses.length === 0) {
                coursesList.innerHTML = `<p class="text-xs text-slate-500 text-center py-2">لا توجد دورات متاحة لمدرسة هذا المعلم. يرجى إتاحة دورات للمدرسة أولاً.</p>`;
                document.getElementById('select_all_teacher_courses').disabled = true;
                document.getElementById('select_all_teacher_courses').checked = false;
                return;
            }
            
            document.getElementById('select_all_teacher_courses').disabled = false;
            
            courses.forEach(c => {
                const isChecked = assignedCourseIds.includes(c.id) ? 'checked' : '';
                const div = document.createElement('div');
                div.className = 'flex items-center';
                div.innerHTML = `
                    <input type="checkbox" name="course_ids[]" value="${c.id}" id="teacher_course_${c.id}" ${isChecked} class="teacher-course-checkbox ml-2 w-4 h-4 rounded text-primary-600 focus:ring-primary-500 border-slate-800 bg-slate-900/40">
                    <label for="teacher_course_${c.id}" class="text-xs text-white select-none cursor-pointer font-medium">${c.title}</label>
                `;
                coursesList.appendChild(div);
            });

            // Bind individual checkbox events
            const checkboxes = document.querySelectorAll('.teacher-course-checkbox');
            checkboxes.forEach(cb => {
                cb.addEventListener('change', function() {
                    const allChecked = Array.from(checkboxes).every(c => c.checked);
                    document.getElementById('select_all_teacher_courses').checked = allChecked;
                });
            });

            // Set initial "Select All" checked state
            const allChecked = Array.from(checkboxes).every(c => c.checked) && checkboxes.length > 0;
            document.getElementById('select_all_teacher_courses').checked = allChecked;

        } else {
            coursesContainer.classList.add('hidden');
            coursesList.innerHTML = '';
        }
    }

    document.getElementById('school_id').addEventListener('change', updateTeacherCourses);

    document.getElementById('select_all_teacher_courses').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.teacher-course-checkbox');
        checkboxes.forEach(cb => cb.checked = this.checked);
    });

    // Run on startup
    document.addEventListener('DOMContentLoaded', toggleSchoolField);
</script>
@endsection
