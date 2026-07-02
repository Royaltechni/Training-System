@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fadeIn">
    <!-- Course assignment list -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-slate-800/30 border border-slate-700/40 rounded-3xl p-6 shadow-xl">
            <h3 class="text-lg font-bold text-white mb-4">{{ __('الدورات التدريبية المتاحة وتوزيعها على المدارس') }}</h3>
            
            <!-- Search & Page Size Form -->
            <form method="GET" action="{{ route('admin.courses') }}" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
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
                        <a href="{{ route('admin.courses') }}" class="absolute inset-y-0 left-0 pl-3 flex items-center text-xs text-slate-500 hover:text-white">✕</a>
                    @endif
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-right text-slate-300">
                    <thead class="text-xs text-slate-400 border-b border-slate-700/50 bg-slate-800/40">
                        <tr>
                            <th class="px-4 py-3">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'title', 'sort_order' => request('sort_by') === 'title' && request('sort_order') === 'asc' ? 'desc' : 'asc']) }}" class="inline-flex items-center gap-1">
                                    {{ __('عنوان الدورة') }}
                                    @if(request('sort_by') === 'title')
                                        {{ request('sort_order') === 'asc' ? '▲' : '▼' }}
                                    @else
                                        <span class="text-slate-600">⇅</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-3">{{ __('المدرب') }}</th>
                            <th class="px-4 py-3">{{ __('المدارس الحاصلة على حق الوصول') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-850">
                        @forelse($courses as $course)
                            <tr class="hover:bg-slate-800/20 transition">
                                <td class="px-4 py-4">
                                    <p class="font-semibold text-white">{{ $course->title }}</p>
                                    <p class="text-slate-500 text-xs mt-1 truncate max-w-md">{{ $course->description }}</p>
                                </td>
                                <td class="px-4 py-4 text-xs text-slate-400">{{ $course->trainer->name ?? __('غير محدد') }}</td>
                                <td class="px-4 py-4">
                                    <div class="flex flex-wrap gap-2">
                                        @forelse($course->schools as $school)
                                            <span class="inline-flex items-center text-[10px] bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 px-2.5 py-1 rounded-full font-semibold">
                                                {{ $school->name }}
                                                
                                                <!-- Unassign button -->
                                                <form action="{{ route('admin.courses.unassign') }}" method="POST" class="inline ml-1" onsubmit="return confirm('{{ __('هل تريد إلغاء إتاحة هذه الدورة لهذه المدرسة؟') }}')">
                                                    @csrf
                                                    <input type="hidden" name="course_id" value="{{ $course->id }}">
                                                    <input type="hidden" name="school_id" value="{{ $school->id }}">
                                                    <button type="submit" class="text-indigo-400 hover:text-red-400 focus:outline-none transition mr-1">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    </button>
                                                </form>
                                            </span>
                                        @empty
                                            <span class="text-xs text-slate-500 font-medium">{{ __('غير متاحة لأي مدرسة حالياً.') }}</span>
                                        @endforelse
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-8 text-center text-slate-500">{{ __('لا توجد نتائج مطابقة') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Links -->
            <div class="mt-4">
                {{ $courses->links() }}
            </div>
        </div>
    </div>

    <!-- Course assignment form -->
    <div class="space-y-6">
        <div class="bg-slate-800/50 border border-slate-700/50 rounded-3xl p-6 shadow-xl sticky top-6">
            <h3 class="text-lg font-bold text-white mb-6">{{ __('إتاحة كورسات لمدرسة') }}</h3>
            
            <form action="{{ route('admin.courses.assign') }}" method="POST" class="space-y-5" onsubmit="return validateForm()">
                @csrf
                
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-2">{{ __('الدورات التدريبية المتاحة') }}</label>
                    <div class="flex items-center mb-2 px-1">
                        <input type="checkbox" id="select_all_courses" class="ml-2 w-4 h-4 rounded text-primary-600 focus:ring-primary-500 border-slate-850 bg-slate-950/50">
                        <label for="select_all_courses" class="text-xs font-semibold text-slate-450 select-none cursor-pointer">{{ __('تحديد الكل') }}</label>
                    </div>
                    <div class="max-h-60 overflow-y-auto space-y-2 border border-slate-800 rounded-2xl p-4 bg-slate-950/50 shadow-inner">
                        @foreach(\App\Models\Course::all() as $c)
                            <div class="flex items-center">
                                <input type="checkbox" name="course_ids[]" value="{{ $c->id }}" id="course_{{ $c->id }}" class="course-checkbox ml-2 w-4 h-4 rounded text-primary-600 focus:ring-primary-500 border-slate-800 bg-slate-900/40">
                                <label for="course_{{ $c->id }}" class="text-xs text-white select-none cursor-pointer font-medium">{{ $c->title }}</label>
                            </div>
                        @endforeach
                    </div>
                    <p id="error-message" class="text-xs text-red-500 mt-1 hidden">{{ __('يرجى تحديد كورس واحد على الأقل.') }}</p>
                </div>

                <div>
                    <label for="school_id" class="block text-xs font-semibold text-slate-400 mb-2">{{ __('المدرسة المستهدفة') }}</label>
                    <select name="school_id" id="school_id" required
                        class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150">
                        <option value="">— {{ __('اختر المدرسة') }} —</option>
                        @foreach($schools as $school)
                            <option value="{{ $school->id }}">{{ $school->name }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="w-full py-3.5 bg-primary-600 hover:bg-primary-500 text-white rounded-2xl font-bold text-sm shadow-lg shadow-primary-600/30 transition duration-150">
                    {{ __('تأكيد إتاحة الدورات المحددة') }}
                </button>
            </form>
        </div>

        <script>
            document.getElementById('select_all_courses').addEventListener('change', function() {
                const checkboxes = document.querySelectorAll('.course-checkbox');
                checkboxes.forEach(cb => cb.checked = this.checked);
            });

            const checkboxes = document.querySelectorAll('.course-checkbox');
            checkboxes.forEach(cb => {
                cb.addEventListener('change', function() {
                    const allChecked = Array.from(checkboxes).every(c => c.checked);
                    document.getElementById('select_all_courses').checked = allChecked;
                });
            });

            function validateForm() {
                const checkedCount = document.querySelectorAll('.course-checkbox:checked').length;
                const errorMsg = document.getElementById('error-message');
                if (checkedCount === 0) {
                    errorMsg.classList.remove('hidden');
                    return false;
                }
                errorMsg.classList.add('hidden');
                return true;
            }
        </script>
    </div>
</div>
@endsection
