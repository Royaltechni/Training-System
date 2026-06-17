@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fadeIn">
    <!-- Course assignment list -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-slate-800/30 border border-slate-700/40 rounded-3xl p-6 shadow-xl">
            <h3 class="text-lg font-bold text-white mb-4">الدورات التدريبية المتاحة وتوزيعها على المدارس</h3>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-right text-slate-300">
                    <thead class="text-xs text-slate-400 border-b border-slate-700/50 bg-slate-800/40">
                        <tr>
                            <th class="px-4 py-3">عنوان الدورة</th>
                            <th class="px-4 py-3">المدرب</th>
                            <th class="px-4 py-3">المدارس الحاصلة على حق الوصول</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-850">
                        @forelse($courses as $course)
                            <tr class="hover:bg-slate-800/20 transition">
                                <td class="px-4 py-4">
                                    <p class="font-semibold text-white">{{ $course->title }}</p>
                                    <p class="text-slate-500 text-xs mt-1 truncate max-w-md">{{ $course->description }}</p>
                                </td>
                                <td class="px-4 py-4 text-xs text-slate-400">{{ $course->trainer->name ?? 'غير محدد' }}</td>
                                <td class="px-4 py-4">
                                    <div class="flex flex-wrap gap-2">
                                        @forelse($course->schools as $school)
                                            <span class="inline-flex items-center text-[10px] bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 px-2.5 py-1 rounded-full font-semibold">
                                                {{ $school->name }}
                                                
                                                <!-- Unassign button -->
                                                <form action="{{ route('admin.courses.unassign') }}" method="POST" class="inline ml-1" onsubmit="return confirm('هل تريد إلغاء إتاحة هذه الدورة لهذه المدرسة؟')">
                                                    @csrf
                                                    <input type="hidden" name="course_id" value="{{ $course->id }}">
                                                    <input type="hidden" name="school_id" value="{{ $school->id }}">
                                                    <button type="submit" class="text-indigo-400 hover:text-red-400 focus:outline-none transition mr-1">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    </button>
                                                </form>
                                            </span>
                                        @empty
                                            <span class="text-xs text-slate-500 font-medium">غير متاحة لأي مدرسة حالياً.</span>
                                        @endforelse
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-8 text-center text-slate-500">لا توجد دورات تدريبية مضافة بعد.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Course assignment form -->
    <div class="space-y-6">
        <div class="bg-slate-800/50 border border-slate-700/50 rounded-3xl p-6 shadow-xl sticky top-6">
            <h3 class="text-lg font-bold text-white mb-6">إتاحة كورس لمدرسة</h3>
            
            <form action="{{ route('admin.courses.assign') }}" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label for="course_id" class="block text-xs font-semibold text-slate-400 mb-2">الدورة التدريبية</label>
                    <select name="course_id" id="course_id" required
                        class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150">
                        <option value="">— اختر الدورة —</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->title }} ({{ $course->trainer->name ?? 'بدون مدرب' }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="school_id" class="block text-xs font-semibold text-slate-400 mb-2">المدرسة المستهدفة</label>
                    <select name="school_id" id="school_id" required
                        class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150">
                        <option value="">— اختر المدرسة —</option>
                        @foreach($schools as $school)
                            <option value="{{ $school->id }}">{{ $school->name }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="w-full py-3.5 bg-primary-600 hover:bg-primary-500 text-white rounded-2xl font-bold text-sm shadow-lg shadow-primary-600/30 transition duration-150">
                    تأكيد إتاحة الدورة
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
