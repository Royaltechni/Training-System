@extends('layouts.app')

@section('content')
@if(app()->environment(['local', 'testing']))
<div class="mb-6 rounded-xl border border-amber-400 p-4" dir="rtl">
    <a href="{{ route('teacher.payment-simulation') }}" class="font-bold text-amber-500">تجربة الدفع والتسجيل — محاكاة بدون أموال حقيقية</a>
</div>
@endif
<div class="space-y-8 animate-fadeIn">
    <!-- Header -->
    <div>
        <h2 class="text-2xl font-black text-white">كتالوج الدورات التدريبية المتاحة لك</h2>
        <p class="text-slate-400 text-sm mt-1">يمكنك تصفح ومتابعة دراسة الكورسات المعتمدة لمدرستك من هذه الصفحة.</p>
    </div>

    <!-- Courses Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($courses as $course)
            @php
                $prog = $progressList->get($course->id);
                $percent = $prog ? $prog->progress_percent : 0;
                $passed = $prog ? $prog->passed : false;
            @endphp
            
            <div class="bg-slate-800/30 border border-slate-700/40 rounded-3xl overflow-hidden hover:border-primary-500/50 hover:shadow-2xl transition flex flex-col justify-between">
                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="bg-primary-500/10 text-primary-400 text-[10px] font-bold px-3 py-1 rounded-full border border-primary-500/10">
                            {{ $course->duration_hours }} ساعة معتمدة
                        </span>
                        
                        @if($passed)
                            <span class="bg-emerald-500/10 text-emerald-400 text-[10px] font-bold px-3 py-1 rounded-full border border-emerald-500/10">
                                مكتمل ومجتاز
                            </span>
                        @elseif($percent > 0)
                            <span class="bg-amber-500/10 text-amber-400 text-[10px] font-bold px-3 py-1 rounded-full border border-amber-500/10">
                                قيد الدراسة
                            </span>
                        @else
                            <span class="bg-slate-800 text-slate-500 text-[10px] font-bold px-3 py-1 rounded-full border border-slate-700">
                                لم يبدأ بعد
                            </span>
                        @endif
                    </div>

                    <h3 class="font-bold text-white text-base leading-snug line-clamp-2">{{ $course->title }}</h3>
                    <p class="text-xs text-slate-400 line-clamp-3 leading-relaxed">{{ $course->description }}</p>
                    
                    <!-- Progress Section -->
                    <div class="space-y-1.5 pt-2">
                        <div class="flex justify-between text-xs text-slate-400">
                            <span>نسبة مشاهدة الفيديوهات:</span>
                            <span class="font-bold text-white">{{ $percent }}%</span>
                        </div>
                        <div class="w-full bg-slate-700 rounded-full h-1.5 overflow-hidden">
                            <div class="bg-gradient-to-l from-primary-500 to-indigo-400 h-1.5 rounded-full" style="width: {{ $percent }}%"></div>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-slate-950/40 border-t border-slate-800/80 flex items-center justify-between gap-4">
                    <a href="{{ route('teacher.course', $course->id) }}" class="flex-1 text-center py-2.5 bg-primary-600 hover:bg-primary-500 text-white rounded-xl text-xs font-bold transition">
                        @if($percent > 0)
                            متابعة التعلم
                        @else
                            ابدأ الدورة الآن
                        @endif
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center text-slate-500 space-y-3">
                <svg class="w-16 h-16 mx-auto text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <p class="font-bold text-white">لا توجد دورات متاحة لمدرستك حالياً.</p>
                <p class="text-xs">يرجى مراجعة مدير النظام أو مدير المدرسة لإتاحة الدورات لك.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
