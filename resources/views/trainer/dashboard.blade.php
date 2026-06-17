@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fadeIn">
    <!-- List of trainer's courses (Left section) -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-slate-800/30 border border-slate-700/40 rounded-3xl p-6 shadow-xl">
            <h3 class="text-lg font-bold text-white mb-4">الدورات التدريبية المضافة بواسطتك</h3>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                @forelse($courses as $course)
                    <div class="bg-slate-900/60 border border-slate-800/80 rounded-2xl overflow-hidden hover:border-primary-500/50 transition flex flex-col justify-between">
                        <div class="p-6 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="bg-primary-500/10 text-primary-400 text-[10px] font-bold px-2 py-0.5 rounded-full border border-primary-500/10">
                                    {{ $course->duration_hours }} ساعة
                                </span>
                                <span class="text-xs text-slate-500 font-mono">ID: #{{ $course->id }}</span>
                            </div>
                            
                            <h4 class="font-bold text-white text-base leading-snug line-clamp-1">{{ $course->title }}</h4>
                            <p class="text-xs text-slate-400 line-clamp-3 leading-relaxed">{{ $course->description }}</p>
                            
                            <div class="pt-3 flex items-center justify-between text-xs text-slate-500">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 ml-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                    {{ $course->videos->count() }} فيديو
                                </span>
                                
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 ml-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                    @if($course->quiz)
                                        {{ $course->quiz->questions->count() }} سؤال
                                    @else
                                        لا يوجد اختبار
                                    @endif
                                </span>
                            </div>
                        </div>
                        
                        <div class="px-6 py-4 bg-slate-950/40 border-t border-slate-800/80 flex items-center justify-between">
                            <a href="{{ route('trainer.courses.edit', $course->id) }}" class="flex-1 text-center py-2 bg-primary-600 hover:bg-primary-500 text-white rounded-xl text-xs font-bold transition shadow-md shadow-primary-600/10">
                                إدارة الكورس ومحتواه
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center text-slate-500 space-y-2">
                        <p>لم تقم بإضافة أي دورة تدريبية بعد.</p>
                        <p class="text-xs">استخدم النموذج المرفق لإضافة دورتك الأولى.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Create Course Form (Right section) -->
    <div class="space-y-6">
        <!-- Check dynamic permissions -->
        @if(auth()->user()->hasPermission('create_courses'))
            <div class="bg-slate-800/50 border border-slate-700/50 rounded-3xl p-6 shadow-xl sticky top-6">
                <h3 class="text-lg font-bold text-white mb-6">إنشاء دورة تدريبية جديدة</h3>
                
                <form action="{{ route('trainer.courses.store') }}" method="POST" class="space-y-5">
                    @csrf
                    
                    <div>
                        <label for="title" class="block text-xs font-semibold text-slate-400 mb-2">عنوان الدورة</label>
                        <input type="text" name="title" id="title" required placeholder="مثال: أساسيات الشبكات للمدارس"
                            class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150">
                    </div>

                    <div>
                        <label for="duration_hours" class="block text-xs font-semibold text-slate-400 mb-2">مدة الدورة (بالساعات)</label>
                        <input type="number" name="duration_hours" id="duration_hours" required min="1" placeholder="مثال: 12"
                            class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150 text-left" dir="ltr">
                    </div>

                    <div>
                        <label for="description" class="block text-xs font-semibold text-slate-400 mb-2">الوصف المختصر</label>
                        <textarea name="description" id="description" required rows="3" placeholder="اكتب وصفاً موجزاً للدورة التدريبية..."
                            class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150"></textarea>
                    </div>

                    <div>
                        <label for="details" class="block text-xs font-semibold text-slate-400 mb-2">المحتوى بالتفصيل (اختياري)</label>
                        <textarea name="details" id="details" rows="4" placeholder="تفاصيل المنهج، المخرجات، المتطلبات..."
                            class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150"></textarea>
                    </div>

                    <button type="submit" class="w-full py-3.5 bg-primary-600 hover:bg-primary-500 text-white rounded-2xl font-bold text-sm shadow-lg shadow-primary-600/30 transition duration-150">
                        إنشاء وحفظ الدورة
                    </button>
                </form>
            </div>
        @else
            <div class="bg-rose-500/10 border border-rose-500/20 rounded-3xl p-6 shadow-xl text-center text-rose-400">
                <svg class="w-12 h-12 mx-auto mb-3 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                <h4 class="font-bold">إضافة الدورات التدريبية معطلة</h4>
                <p class="text-xs text-slate-400 mt-2">عذراً، قام مدير النظام بتعطيل صلاحية "إنشاء الكورسات" الخاصة بدور المدرب حالياً.</p>
            </div>
        @endif
    </div>
</div>
@endsection
