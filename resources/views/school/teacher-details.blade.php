@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-8 animate-fadeIn">
    <!-- Header Back -->
    <div class="flex items-center space-x-3 space-x-reverse">
        <a href="{{ route('school.dashboard') }}" class="p-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </a>
        <div>
            <h2 class="text-xl font-bold text-white">الملف التعليمي للمعلم</h2>
            <p class="text-slate-400 text-xs mt-1">الاسم: <span class="text-primary-400 font-semibold">{{ $teacher->name }}</span> | البريد: <span class="text-slate-300">{{ $teacher->email }}</span></p>
        </div>
    </div>

    <!-- Details Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <!-- Courses Enrolled & Progress -->
        <div class="bg-slate-800/30 border border-slate-700/40 rounded-3xl p-6 shadow-xl space-y-4">
            <h3 class="font-bold text-white text-base border-b border-slate-750 pb-2">الدورات التدريبية والتقدم</h3>
            
            <div class="space-y-4">
                @forelse($teacher->progress as $prog)
                    <div class="p-4 bg-slate-900/40 border border-slate-850 rounded-2xl space-y-3">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="text-xs font-bold text-white">{{ $prog->course->title }}</h4>
                                <span class="text-[10px] text-slate-500 mt-1 block">مدة الدورة المعتمدة: {{ $prog->course->duration_hours }} ساعة</span>
                            </div>
                            <span class="text-xs font-bold text-primary-400">{{ $prog->progress_percent }}%</span>
                        </div>
                        
                        <!-- Progress bar -->
                        <div class="w-full bg-slate-700 rounded-full h-1.5 overflow-hidden">
                            <div class="bg-gradient-to-l from-primary-500 to-indigo-400 h-1.5 rounded-full" style="width: {{ $prog->progress_percent }}%"></div>
                        </div>

                        <div class="flex justify-between items-center text-[10px] pt-1">
                            <span class="text-slate-400">فيديوهات مكتملة: {{ is_array($prog->completed_videos) ? count($prog->completed_videos) : 0 }} / {{ $prog->course->videos->count() }}</span>
                            
                            @if($prog->passed)
                                <span class="text-emerald-400 font-bold bg-emerald-500/10 px-2 py-0.5 rounded border border-emerald-500/20">اجتاز الاختبار بنجاح ({{ $prog->score }}%)</span>
                            @elseif($prog->score !== null)
                                <span class="text-rose-400 font-bold bg-rose-500/10 px-2 py-0.5 rounded border border-rose-500/20">لم يجتز بعد (آخر درجة: {{ $prog->score }}%)</span>
                            @else
                                <span class="text-slate-500">لم يؤدِّ الاختبار بعد</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 text-center py-6">المعلم لم يبدأ أو يسجل في أي دورات بعد.</p>
                @endforelse
            </div>
        </div>

        <!-- Earned Certificates -->
        <div class="bg-slate-800/30 border border-slate-700/40 rounded-3xl p-6 shadow-xl space-y-4">
            <h3 class="font-bold text-white text-base border-b border-slate-750 pb-2">الشهادات المستحقة</h3>

            <div class="space-y-4">
                @forelse($teacher->certificates as $cert)
                    <div class="p-4 bg-slate-900/60 border border-slate-850 rounded-2xl hover:border-slate-700 transition flex items-center justify-between">
                        <div class="space-y-1.5">
                            <h4 class="text-xs font-bold text-white">{{ $cert->course->title }}</h4>
                            <div class="flex space-x-3 space-x-reverse text-[9px] text-slate-500">
                                <span>تاريخ الإصدار: {{ $cert->issue_date }}</span>
                                <span>الرمز: {{ $cert->certificate_code }}</span>
                            </div>
                        </div>

                        @if(auth()->user()->hasPermission('download_certificates'))
                            <a href="{{ route('teacher.certificate', $cert->id) }}" target="_blank"
                               class="p-2.5 bg-emerald-500/10 hover:bg-emerald-600 text-emerald-400 hover:text-white rounded-xl border border-emerald-500/10 hover:border-transparent transition shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </a>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-12 text-slate-500 space-y-2">
                        <svg class="w-12 h-12 mx-auto text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <p class="text-xs">لا توجد شهادات مصدرة لهذا المعلم حالياً.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- Course Allocation Card -->
    <div class="bg-slate-800/30 border border-slate-700/40 rounded-3xl p-6 shadow-xl space-y-4">
        <h3 class="font-bold text-white text-base border-b border-slate-750 pb-2">تخصيص الكورسات للمعلم</h3>
        
        <form action="{{ route('school.teachers.assign-courses', $teacher->id) }}" method="POST" class="space-y-4">
            @csrf
            
            <div class="flex items-center mb-2 px-1">
                <input type="checkbox" id="select_all_school_courses" class="ml-2 w-4 h-4 rounded text-primary-600 focus:ring-primary-500 border-slate-850 bg-slate-950/50">
                <label for="select_all_school_courses" class="text-xs font-semibold text-slate-450 select-none cursor-pointer">تحديد الكل</label>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-60 overflow-y-auto border border-slate-800 rounded-2xl p-4 bg-slate-950/50">
                @php
                    $schoolCourses = auth()->user()->school->allowedCourses;
                    $assignedCourseIds = $teacher->assignedCourses->pluck('id')->toArray();
                @endphp
                @forelse($schoolCourses as $c)
                    <div class="flex items-center p-2 bg-slate-900/20 border border-slate-850 rounded-xl">
                        <input type="checkbox" name="course_ids[]" value="{{ $c->id }}" id="school_course_{{ $c->id }}" 
                            {{ in_array($c->id, $assignedCourseIds) ? 'checked' : '' }}
                            class="school-course-checkbox ml-2 w-4 h-4 rounded text-primary-600 focus:ring-primary-500 border-slate-800 bg-slate-900/40">
                        <label for="school_course_{{ $c->id }}" class="text-xs text-white select-none cursor-pointer font-medium">{{ $c->title }}</label>
                    </div>
                @empty
                    <div class="col-span-2 text-center text-xs text-slate-500 py-4">
                        لا توجد كورسات متاحة للمدرسة حالياً. يرجى التواصل مع مدير النظام.
                    </div>
                @endforelse
            </div>

            @if($schoolCourses->isNotEmpty())
                <div class="flex justify-end pt-2">
                    <button type="submit" class="px-6 py-2.5 bg-primary-600 hover:bg-primary-500 text-white rounded-xl font-bold text-xs shadow-md shadow-primary-600/20 transition">
                        حفظ التعديلات وتحديث الصلاحيات
                    </button>
                </div>
            @endif
        </form>
    </div>

</div>

<script>
    document.getElementById('select_all_school_courses').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.school-course-checkbox');
        checkboxes.forEach(cb => cb.checked = this.checked);
    });

    const checkboxes = document.querySelectorAll('.school-course-checkbox');
    checkboxes.forEach(cb => {
        cb.addEventListener('change', function() {
            const allChecked = Array.from(checkboxes).every(c => c.checked);
            document.getElementById('select_all_school_courses').checked = allChecked;
        });
    });

    // Run initially to set "Select All" checked state
    if (checkboxes.length > 0) {
        const allChecked = Array.from(checkboxes).every(c => c.checked);
        document.getElementById('select_all_school_courses').checked = allChecked;
    }
</script>
@endsection
