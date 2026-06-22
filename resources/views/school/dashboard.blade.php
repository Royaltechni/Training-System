@extends('layouts.app')

@section('content')
<div class="space-y-8 animate-fadeIn">
    <!-- Header -->
    <div>
        <h2 class="text-2xl font-black text-white">{{ __('لوحة تحكم مدير المدرسة') }}</h2>
        <p class="text-slate-400 text-sm mt-1">{{ __('مدرستك:') }} <span class="text-primary-400 font-semibold">{{ $school->name }}</span></p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 max-w-2xl">
        <!-- Teachers Count -->
        <div class="bg-slate-800/50 border border-slate-700/50 rounded-2xl p-6 flex items-center space-x-4 space-x-reverse shadow-xl">
            <div class="w-12 h-12 rounded-xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
            <div>
                <span class="block text-slate-400 text-xs font-semibold">{{ __('عدد المعلمين المشتركين') }}</span>
                <span class="text-2xl font-black text-white leading-none mt-1 inline-block">{{ $teachersCount }} {{ __('معلم') }}</span>
            </div>
        </div>

        <!-- Certificates Count -->
        <div class="bg-slate-800/50 border border-slate-700/50 rounded-2xl p-6 flex items-center space-x-4 space-x-reverse shadow-xl">
            <div class="w-12 h-12 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <span class="block text-slate-400 text-xs font-semibold">{{ __('إجمالي الشهادات الصادرة') }}</span>
                <span class="text-2xl font-black text-white leading-none mt-1 inline-block">{{ $certificatesCount }} {{ __('شهادة') }}</span>
            </div>
        </div>
    </div>

    <!-- Teachers Progress List -->
    <div class="bg-slate-800/30 border border-slate-700/40 rounded-3xl p-6 shadow-xl">
        <h3 class="text-base font-bold text-white mb-4">{{ __('تتبع المعلمين ومستويات إنجاز الكورسات') }}</h3>
        
        <!-- Search & Page Size Form -->
        <form method="GET" action="{{ route('school.dashboard') }}" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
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
                    <a href="{{ route('school.dashboard') }}" class="absolute inset-y-0 left-0 pl-3 flex items-center text-xs text-slate-500 hover:text-white">✕</a>
                @endif
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-right text-slate-300">
                <thead class="text-xs text-slate-400 border-b border-slate-700/50 bg-slate-800/40">
                    <tr>
                        <th class="px-4 py-3">
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'name', 'sort_order' => request('sort_by') === 'name' && request('sort_order') === 'asc' ? 'desc' : 'asc']) }}" class="inline-flex items-center gap-1">
                                {{ __('اسم المعلم') }}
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
                        <th class="px-4 py-3">{{ __('الدورات التدريبية الملتحق بها ومستوى التقدم') }}</th>
                        <th class="px-4 py-3 text-center">{{ __('الشهادات المستحقة') }}</th>
                        <th class="px-4 py-3 text-center">{{ __('التفاصيل') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-850">
                    @forelse($teachers as $teacher)
                        <tr class="hover:bg-slate-800/20 transition">
                            <td class="px-4 py-4 font-semibold text-white">{{ $teacher->name }}</td>
                            <td class="px-4 py-4 font-mono text-xs text-slate-400">{{ $teacher->email }}</td>
                            <td class="px-4 py-4">
                                <div class="space-y-3 max-w-md">
                                    @forelse($teacher->progress as $prog)
                                        <div class="space-y-1">
                                            <div class="flex justify-between text-xs font-semibold text-slate-300">
                                                <span class="truncate max-w-[200px]">{{ $prog->course->title }}</span>
                                                <span class="text-primary-400">{{ $prog->progress_percent }}%</span>
                                            </div>
                                            <!-- Progress Bar -->
                                            <div class="w-full bg-slate-700 rounded-full h-1.5 overflow-hidden">
                                                <div class="bg-gradient-to-l from-primary-500 to-indigo-400 h-1.5 rounded-full" style="width: {{ $prog->progress_percent }}%"></div>
                                            </div>
                                        </div>
                                    @empty
                                        <span class="text-xs text-slate-500">{{ __('لم يسجل في أي دورة بعد.') }}</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-4 py-4 text-center">
                                <div class="flex flex-col items-center gap-1.5">
                                    @forelse($teacher->certificates as $cert)
                                        @if(auth()->user()->hasPermission('download_certificates'))
                                            <a href="{{ route('teacher.certificate', $cert->id) }}" target="_blank"
                                               class="inline-flex items-center text-[10px] bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 hover:bg-emerald-600 hover:text-white px-2.5 py-1 rounded-full font-bold transition">
                                                <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                {{ $cert->course->title }} ({{ $cert->hours }} {{ __('س') }})
                                            </a>
                                        @else
                                            <span class="text-[10px] bg-slate-800 text-slate-500 border border-slate-700 px-2.5 py-1 rounded-full font-bold">
                                                {{ $cert->course->title }}
                                            </span>
                                        @endif
                                    @empty
                                        <span class="text-xs text-slate-500">{{ __('لا توجد شهادات صادرة بعد.') }}</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-4 py-4 text-center">
                                <a href="{{ route('school.teachers.show', $teacher->id) }}" class="inline-flex items-center text-xs text-primary-400 hover:text-white bg-primary-500/10 hover:bg-primary-600 px-3 py-1.5 rounded-xl border border-primary-500/10 hover:border-transparent transition">
                                    {{ __('استعراض') }}
                                </a>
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
            {{ $teachers->links() }}
        </div>
    </div>
</div>
@endsection
