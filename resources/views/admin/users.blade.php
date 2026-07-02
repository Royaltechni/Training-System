@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fadeIn">
    <!-- List of Users -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-slate-800/30 border border-slate-700/40 rounded-3xl p-6 shadow-xl">
            <h3 class="text-lg font-bold text-white mb-4">{{ __('إدارة الحسابات المسجلة') }}</h3>
            
            <!-- Search & Page Size Form -->
            <form method="GET" action="{{ route('admin.users') }}" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
                @foreach(request()->except(['search', 'per_page', 'page']) as $key => $value)
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endforeach
                
                <div class="flex items-center gap-2">
                    <label class="text-xs text-slate-400">{{ __('عرض') }}</label>
                    <select name="per_page" onchange="this.form.submit()" class="bg-slate-950/50 border border-slate-800 rounded-xl text-xs text-white px-2.5 py-1 focus:outline-none">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                    <label class="text-xs text-slate-400">{{ __('مدخلات') }}</label>
                </div>
                
                <div class="relative w-full sm:w-64">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('بحث في الجدول...') }}" 
                        class="w-full bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-xl text-xs text-white px-3 py-2 focus:outline-none">
                    @if(request('search'))
                        <a href="{{ route('admin.users') }}" class="absolute inset-y-0 left-0 pl-3 flex items-center text-xs text-slate-500 hover:text-white">✕</a>
                    @endif
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-right text-slate-300">
                    <thead class="text-xs text-slate-400 border-b border-slate-700/50 bg-slate-800/40">
                        <tr>
                            <th class="px-4 py-3">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'name', 'sort_order' => request('sort_by') === 'name' && request('sort_order') === 'asc' ? 'desc' : 'asc']) }}" class="inline-flex items-center gap-1">
                                    {{ __('الاسم') }}
                                    @if(request('sort_by') === 'name')
                                        {{ request('sort_order') === 'asc' ? '▲' : '▼' }}
                                    @else
                                        <span class="text-slate-600">⇅</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-3">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'email', 'sort_order' => request('sort_by') === 'email' && request('sort_order') === 'asc' ? 'desc' : 'asc']) }}" class="inline-flex items-center gap-1">
                                    {{ __('البريد الإلكتروني') }}
                                    @if(request('sort_by') === 'email')
                                        {{ request('sort_order') === 'asc' ? '▲' : '▼' }}
                                    @else
                                        <span class="text-slate-600">⇅</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-3 whitespace-nowrap min-w-[130px]">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'role', 'sort_order' => request('sort_by') === 'role' && request('sort_order') === 'asc' ? 'desc' : 'asc']) }}" class="inline-flex items-center gap-1">
                                    {{ __('الدور') }}
                                    @if(request('sort_by') === 'role')
                                        {{ request('sort_order') === 'asc' ? '▲' : '▼' }}
                                    @else
                                        <span class="text-slate-650">⇅</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-3">{{ __('المدرسة التابعة') }}</th>
                            <th class="px-4 py-3 text-center">{{ __('الإجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse($users as $user)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-4 py-4 font-semibold text-slate-800">{{ $user->name }}</td>
                                <td class="px-4 py-4 font-mono text-xs text-slate-500">{{ $user->email }}</td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold 
                                        {{ $user->role === 'super_admin' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 
                                           ($user->role === 'trainer' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 
                                           ($user->role === 'school_admin' ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 
                                            'bg-emerald-50 text-emerald-700 border border-emerald-200')) }}">
                                        @if($user->role === 'super_admin') Super Admin
                                        @elseif($user->role === 'trainer') Trainer
                                        @elseif($user->role === 'school_admin') {{ __('مدير مدرسة') }}
                                        @elseif($user->role === 'teacher') {{ __('معلم') }}
                                        @endif
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-xs text-slate-500">
                                    {{ $user->school->name ?? '—' }}
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <div class="flex items-center justify-center space-x-2 space-x-reverse">
                                        <!-- Edit -->
                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="p-2 bg-blue-50 hover:bg-blue-600 text-blue-600 hover:text-white rounded-xl border border-blue-100 hover:border-transparent transition duration-150 shadow-sm" title="تعديل">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>
                                        <!-- Delete -->
                                        @if($user->id !== auth()->id())
                                            <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" onsubmit="return confirm('{{ __('هل أنت متأكد من حذف هذا الحساب؟') }}')">
                                                @csrf
                                                <button type="submit" class="p-2 bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white rounded-xl border border-rose-100 hover:border-transparent transition duration-150 shadow-sm" title="حذف">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-slate-500">{{ __('لا توجد نتائج مطابقة') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Links -->
            <div class="mt-4">
                {{ $users->links() }}
            </div>
        </div>
    </div>

    <!-- Create User Form -->
    <div class="space-y-6">
        <div class="bg-slate-800/50 border border-slate-700/50 rounded-3xl p-6 shadow-xl sticky top-6">
            <h3 class="text-lg font-bold text-white mb-6">{{ __('إنشاء حساب جديد') }}</h3>
            
            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-400 mb-2">{{ __('اسم المستخدم') }}</label>
                    <input type="text" name="name" id="name" required placeholder="{{ __('مثال: يوسف الحربي') }}"
                        class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150">
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-400 mb-2">{{ __('البريد الإلكتروني') }}</label>
                    <input type="email" name="email" id="email" required placeholder="name@domain.com"
                        class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150 text-left" dir="ltr">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-400 mb-2">{{ __('كلمة المرور') }}</label>
                    <input type="password" name="password" id="password" required placeholder="••••••••"
                        class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150 text-left" dir="ltr">
                </div>

                <div>
                    <label for="role" class="block text-xs font-semibold text-slate-400 mb-2">{{ __('الدور الوظيفي') }}</label>
                    <select name="role" id="role" required onchange="toggleSchoolField()"
                        class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150">
                        <option value="teacher" selected>{{ __('معلم') }} (Teacher)</option>
                        <option value="school_admin">{{ __('مدير مدرسة') }} (School Admin)</option>
                        <option value="trainer">{{ __('مدرب') }} (Trainer)</option>
                        <option value="super_admin">{{ __('مدير عام') }} (Super Admin)</option>
                    </select>
                </div>

                <!-- School selection - conditionally visible -->
                <div id="school-container">
                    <label for="school_id" class="block text-xs font-semibold text-slate-400 mb-2">{{ __('المدرسة التابع لها') }}</label>
                    <select name="school_id" id="school_id"
                        class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150">
                        <option value="">— {{ __('اختر المدرسة') }} —</option>
                        @foreach($schools as $school)
                            <option value="{{ $school->id }}">{{ $school->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Courses selection - conditionally visible for teacher -->
                <div id="courses-container" class="space-y-3 hidden">
                    <label class="block text-xs font-semibold text-slate-400 mb-2">{{ __('الدورات التدريبية المخصصة للمعلم') }}</label>
                    <div class="flex items-center mb-1 px-1">
                        <input type="checkbox" id="select_all_teacher_courses" class="ml-2 w-4 h-4 rounded text-primary-600 focus:ring-primary-500 border-slate-850 bg-slate-950/50">
                        <label for="select_all_teacher_courses" class="text-xs font-semibold text-slate-450 select-none cursor-pointer">{{ __('تحديد الكل') }}</label>
                    </div>
                    <div id="teacher-courses-list" class="max-h-60 overflow-y-auto space-y-2 border border-slate-800 rounded-2xl p-4 bg-slate-950/50 shadow-inner">
                        <!-- Checkboxes will be populated dynamically -->
                    </div>
                </div>

                <button type="submit" class="w-full py-3.5 bg-primary-600 hover:bg-primary-500 text-white rounded-2xl font-bold text-sm shadow-lg shadow-primary-600/30 transition duration-150">
                    {{ __('إنشاء الحساب') }}
                </button>
            </form>
        </div>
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

    // Pre-assigned course IDs is empty for user creation
    const assignedCourseIds = [];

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
                coursesList.innerHTML = `<p class="text-xs text-slate-500 text-center py-2">{{ __('لا توجد دورات متاحة لمدرسة هذا المعلم. يرجى إتاحة دورات للمدرسة أولاً.') }}</p>`;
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
                    <label for="teacher_course_${c.id}" class="text-xs text-slate-700 select-none cursor-pointer font-medium">${c.title}</label>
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
    document.getElementById('role').addEventListener('change', updateTeacherCourses);

    document.getElementById('select_all_teacher_courses').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.teacher-course-checkbox');
        checkboxes.forEach(cb => cb.checked = this.checked);
    });

    // Run on startup
    document.addEventListener('DOMContentLoaded', toggleSchoolField);
</script>
@endsection
