@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fadeIn">
    <!-- List of Schools (Left/Main section) -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-slate-800/30 border border-slate-700/40 rounded-3xl p-6 shadow-xl">
            <h3 class="text-lg font-bold text-white mb-4">{{ __('قائمة المدارس الحالية') }}</h3>
            
            <!-- Search & Page Size Form -->
            <form method="GET" action="{{ route('admin.schools') }}" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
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
                        <a href="{{ route('admin.schools') }}" class="absolute inset-y-0 left-0 pl-3 flex items-center text-xs text-slate-500 hover:text-white">✕</a>
                    @endif
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-right text-slate-300">
                    <thead class="text-xs text-slate-400 border-b border-slate-700/50 bg-slate-800/40">
                        <tr>
                            <th class="px-4 py-3">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'name', 'sort_order' => request('sort_by') === 'name' && request('sort_order') === 'asc' ? 'desc' : 'asc']) }}" class="inline-flex items-center gap-1">
                                    {{ __('اسم المدرسة') }}
                                    @if(request('sort_by') === 'name')
                                        {{ request('sort_order') === 'asc' ? '▲' : '▼' }}
                                    @else
                                        <span class="text-slate-600">⇅</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-3">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'email', 'sort_order' => request('sort_by') === 'email' && request('sort_order') === 'asc' ? 'desc' : 'asc']) }}" class="inline-flex items-center gap-1">
                                    {{ __('البريد الإلكتروني للمدرسة') }}
                                    @if(request('sort_by') === 'email')
                                        {{ request('sort_order') === 'asc' ? '▲' : '▼' }}
                                    @else
                                        <span class="text-slate-600">⇅</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-3 text-center">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'users_count', 'sort_order' => request('sort_by') === 'users_count' && request('sort_order') === 'asc' ? 'desc' : 'asc']) }}" class="inline-flex items-center gap-1 justify-center w-full">
                                    {{ __('عدد المدرسين') }}
                                    @if(request('sort_by') === 'users_count')
                                        {{ request('sort_order') === 'asc' ? '▲' : '▼' }}
                                    @else
                                        <span class="text-slate-600">⇅</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-3 text-center">{{ __('الإجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-850">
                        @forelse($schools as $school)
                            <tr class="hover:bg-slate-800/20 transition">
                                <td class="px-4 py-4 font-semibold text-white">{{ $school->name }}</td>
                                <td class="px-4 py-4 font-mono text-xs text-slate-400">{{ $school->email }}</td>
                                <td class="px-4 py-4 text-center">
                                    <span class="bg-primary-500/10 text-primary-400 font-bold px-3 py-1 rounded-full border border-primary-500/10">
                                        {{ $school->users_count }} {{ __('معلم') }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <div class="flex items-center justify-center space-x-2 space-x-reverse">
                                        <!-- Edit -->
                                        <a href="{{ route('admin.schools.edit', $school->id) }}" class="p-2 bg-blue-500/10 hover:bg-blue-500/90 text-blue-400 hover:text-white rounded-xl border border-blue-500/10 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>
                                        <!-- Delete -->
                                        <form action="{{ route('admin.schools.delete', $school->id) }}" method="POST" onsubmit="return confirm('{{ __('هل أنت متأكد من حذف هذه المدرسة؟ سيؤدي ذلك لحذف جميع المدرسين التابعين لها!') }}')">
                                            @csrf
                                            <button type="submit" class="p-2 bg-rose-500/10 hover:bg-rose-500/90 text-rose-400 hover:text-white rounded-xl border border-rose-500/10 transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-slate-500">{{ __('لا توجد نتائج مطابقة') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Links -->
            <div class="mt-4">
                {{ $schools->links() }}
            </div>
        </div>
    </div>

    <!-- Create School Form (Right section) -->
    <div class="space-y-6">
        <div class="bg-slate-800/50 border border-slate-700/50 rounded-3xl p-6 shadow-xl sticky top-6">
            <h3 class="text-lg font-bold text-white mb-6">{{ __('إضافة مدرسة جديدة') }}</h3>
            
            <form action="{{ route('admin.schools.store') }}" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-400 mb-2">{{ __('اسم المدرسة') }}</label>
                    <input type="text" name="name" id="name" required placeholder="{{ __('مثال: مدرسة الرياض الثانوية') }}"
                        class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150">
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-400 mb-2">{{ __('البريد الإلكتروني للمدرسة') }}</label>
                    <input type="email" name="email" id="email" required placeholder="school@domain.com"
                        class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150 text-left" dir="ltr">
                </div>

                <button type="submit" class="w-full py-3.5 bg-primary-600 hover:bg-primary-500 text-white rounded-2xl font-bold text-sm shadow-lg shadow-primary-600/30 transition duration-150">
                    {{ __('حفظ البيانات') }}
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
