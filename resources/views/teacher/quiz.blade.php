@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6 animate-fadeIn">
    <!-- Header -->
    <div class="flex items-center space-x-3 space-x-reverse pb-4 border-b border-slate-800">
        <a href="{{ route('teacher.course', $course->id) }}" class="p-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </a>
        <div>
            <h2 class="text-xl font-bold text-white">اختبار نهاية الكورس: {{ $course->title }}</h2>
            <p class="text-slate-400 text-xs mt-1">المطلوب لاجتياز الدورة: تحقيق نسبة <span class="text-primary-400 font-bold">{{ $quiz->passing_percentage }}%</span> أو أكثر.</p>
        </div>
    </div>

    <!-- Retry Notification -->
    @if($isRetry)
        <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-400 text-xs flex items-start space-x-3 space-x-reverse">
            <svg class="w-5 h-5 shrink-0 mt-0.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <div>
                <p class="font-bold">حالة الاختبار: إعادة محاولة ذكية</p>
                <p class="mt-1 text-slate-400 leading-relaxed">لقد أجبت بشكل صحيح سابقاً على بعض الأسئلة (عددها: {{ count($correctQuestionIds) }} من {{ $totalQuestionsCount }}). نعرض لك الآن **الأسئلة التي أخطأت فيها فقط** لإعادة إجابتها وتعديل درجتك.</p>
            </div>
        </div>
    @else
        <div class="p-4 rounded-2xl bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 text-xs flex items-start space-x-3 space-x-reverse">
            <svg class="w-5 h-5 shrink-0 mt-0.5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div>
                <p class="font-bold">تنبيه الاختبار:</p>
                <p class="mt-1 text-slate-400 leading-relaxed">يحتوي هذا الاختبار على {{ $questions->count() }} سؤال. الإجابة صحيحة تمنحك فرصة لاجتياز الدورة والحصول على الشهادة مباشرة.</p>
            </div>
        </div>
    @endif

    <!-- Quiz Form -->
    <form action="{{ route('teacher.quiz.submit', $course->id) }}" method="POST" class="space-y-6">
        @csrf

        @foreach($questions as $index => $question)
            <div class="bg-slate-800/30 border border-slate-700/40 rounded-3xl p-6 shadow-xl space-y-4">
                <div class="flex items-center space-x-2 space-x-reverse">
                    <span class="w-6 h-6 rounded-lg bg-primary-600 text-white text-[11px] font-bold flex items-center justify-center shrink-0">{{ $index + 1 }}</span>
                    <h3 class="text-sm font-bold text-white leading-relaxed">{{ $question->question_text }}</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                    @if($question->type === 'multiple_choice' && is_array($question->options))
                        @foreach($question->options as $optIndex => $option)
                            <label class="flex items-center p-3.5 bg-slate-900/40 border border-slate-850 hover:border-slate-600 rounded-2xl cursor-pointer transition select-none text-slate-300 hover:text-white">
                                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option }}" required
                                    class="w-4 h-4 text-primary-600 bg-slate-950 border-slate-800 focus:ring-primary-500 ml-3 shrink-0">
                                <span class="text-xs font-semibold">{{ $option }}</span>
                            </label>
                        @endforeach
                    @else
                        <!-- True or False options -->
                        <label class="flex items-center p-3.5 bg-slate-900/40 border border-slate-850 hover:border-slate-600 rounded-2xl cursor-pointer transition select-none text-slate-300 hover:text-white">
                            <input type="radio" name="answers[{{ $question->id }}]" value="صح" required
                                class="w-4 h-4 text-primary-600 bg-slate-950 border-slate-800 focus:ring-primary-500 ml-3 shrink-0">
                            <span class="text-xs font-semibold">صح</span>
                        </label>
                        <label class="flex items-center p-3.5 bg-slate-900/40 border border-slate-850 hover:border-slate-600 rounded-2xl cursor-pointer transition select-none text-slate-300 hover:text-white">
                            <input type="radio" name="answers[{{ $question->id }}]" value="خطأ" required
                                class="w-4 h-4 text-primary-600 bg-slate-950 border-slate-800 focus:ring-primary-500 ml-3 shrink-0">
                            <span class="text-xs font-semibold">خطأ</span>
                        </label>
                    @endif
                </div>
            </div>
        @endforeach

        <button type="submit" class="w-full py-4 bg-gradient-to-r from-primary-600 to-indigo-500 hover:from-primary-500 hover:to-indigo-400 text-white rounded-2xl font-bold text-sm shadow-lg shadow-primary-600/30 transition duration-150">
            إرسال إجابات الأسئلة وتصحيح الاختبار
        </button>
    </form>
</div>
@endsection
