@extends('layouts.app')

@section('content')
<div class="space-y-8 animate-fadeIn">
    <!-- Header -->
    <div>
        <h2 class="text-2xl font-black text-white">لوحة تحكم مدير النظام العامة</h2>
        <p class="text-slate-400 text-sm mt-1">مرحباً بك مجدداً. إليك نظرة سريعة على إحصائيات وأداء المنصة اليوم.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Schools Count -->
        <div class="bg-slate-800/50 border border-slate-700/50 rounded-2xl p-6 flex items-center space-x-4 space-x-reverse shadow-xl">
            <div class="w-12 h-12 rounded-xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
            <div>
                <span class="block text-slate-400 text-xs font-semibold">إجمالي المدارس</span>
                <span class="text-2xl font-black text-white leading-none mt-1 inline-block">{{ $schoolsCount }}</span>
            </div>
        </div>

        <!-- Trainers Count -->
        <div class="bg-slate-800/50 border border-slate-700/50 rounded-2xl p-6 flex items-center space-x-4 space-x-reverse shadow-xl">
            <div class="w-12 h-12 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </div>
            <div>
                <span class="block text-slate-400 text-xs font-semibold">المدربون المعتمدون</span>
                <span class="text-2xl font-black text-white leading-none mt-1 inline-block">{{ $trainersCount }}</span>
            </div>
        </div>

        <!-- Teachers Count -->
        <div class="bg-slate-800/50 border border-slate-700/50 rounded-2xl p-6 flex items-center space-x-4 space-x-reverse shadow-xl">
            <div class="w-12 h-12 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
            <div>
                <span class="block text-slate-400 text-xs font-semibold">المعلمون المستفيدون</span>
                <span class="text-2xl font-black text-white leading-none mt-1 inline-block">{{ $teachersCount }}</span>
            </div>
        </div>

        <!-- Courses Count -->
        <div class="bg-slate-800/50 border border-slate-700/50 rounded-2xl p-6 flex items-center space-x-4 space-x-reverse shadow-xl">
            <div class="w-12 h-12 rounded-xl bg-rose-500/10 text-rose-400 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            </div>
            <div>
                <span class="block text-slate-400 text-xs font-semibold">إجمالي الكورسات</span>
                <span class="text-2xl font-black text-white leading-none mt-1 inline-block">{{ $coursesCount }}</span>
            </div>
        </div>
    </div>

    <!-- Management Shortcut Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Users Table -->
        <div class="bg-slate-800/30 border border-slate-700/40 rounded-3xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-white">آخر الحسابات المسجلة</h3>
                <a href="{{ route('admin.users') }}" class="text-xs text-primary-400 hover:underline">عرض الكل</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-right text-slate-300">
                    <thead class="text-xs text-slate-400 border-b border-slate-700/50 bg-slate-800/40">
                        <tr>
                            <th class="px-4 py-3">الاسم</th>
                            <th class="px-4 py-3">البريد الإلكتروني</th>
                            <th class="px-4 py-3">الدور</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($recentUsers as $user)
                            <tr class="hover:bg-slate-800/20">
                                <td class="px-4 py-3 font-semibold text-white">{{ $user->name }}</td>
                                <td class="px-4 py-3 font-mono text-xs">{{ $user->email }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $user->role === 'super_admin' ? 'bg-red-500/10 text-red-400 border border-red-500/10' : ($user->role === 'trainer' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/10' : ($user->role === 'school_admin' ? 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/10' : 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/10')) }}">
                                        {{ $user->role }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Courses Table -->
        <div class="bg-slate-800/30 border border-slate-700/40 rounded-3xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-white">أحدث الكورسات التدريبية</h3>
                <a href="{{ route('admin.courses') }}" class="text-xs text-primary-400 hover:underline">إدارة التخصيص</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-right text-slate-300">
                    <thead class="text-xs text-slate-400 border-b border-slate-700/50 bg-slate-800/40">
                        <tr>
                            <th class="px-4 py-3">اسم الكورس</th>
                            <th class="px-4 py-3">المدرب</th>
                            <th class="px-4 py-3">المدة الزمنية</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($recentCourses as $course)
                            <tr class="hover:bg-slate-800/20">
                                <td class="px-4 py-3 font-semibold text-white">{{ $course->title }}</td>
                                <td class="px-4 py-3 text-slate-400">{{ $course->trainer->name ?? 'غير محدد' }}</td>
                                <td class="px-4 py-3 text-primary-400 font-bold">{{ $course->duration_hours }} ساعة</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-8 text-center text-slate-500">لا توجد كورسات مسجلة بعد.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
