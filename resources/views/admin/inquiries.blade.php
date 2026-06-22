@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-fadeIn">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">طلبات الاشتراك الواردة</h2>
            <p class="text-slate-500 text-sm mt-1">عرض ومتابعة طلبات التسجيل المقدمة من الزوار عبر صفحة الهبوط</p>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-bold uppercase">إجمالي الطلبات</span>
                <p class="text-3xl font-black text-slate-800">{{ $inquiries->total() }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center text-xl text-slate-600">
                📥
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-bold uppercase">طلبات جديدة</span>
                <p class="text-3xl font-black text-cgeOrange-600">{{ $newCount }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-cgeOrange-50/80 flex items-center justify-center text-xl text-cgeOrange-600">
                ⭐
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-bold uppercase">تم التواصل معها</span>
                <p class="text-3xl font-black text-cgeGreen-600">{{ $contactedCount }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-cgeGreen-50/80 flex items-center justify-center text-xl text-cgeGreen-600">
                ✓
            </div>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
        <form action="{{ route('admin.inquiries') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <!-- Search field -->
            <div class="md:col-span-5">
                <label for="search" class="block text-xs font-semibold text-slate-500 mb-2">البحث العام</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="ابحث بالاسم، الهاتف، الايميل، المدرسة..." 
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 focus:border-primary-500 rounded-2xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition">
            </div>

            <!-- Status filter -->
            <div class="md:col-span-3">
                <label for="status" class="block text-xs font-semibold text-slate-500 mb-2">حالة الطلب</label>
                <select name="status" id="status" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 focus:border-primary-500 rounded-2xl text-sm text-slate-800 focus:outline-none transition">
                    <option value="">جميع الحالات</option>
                    <option value="جديد" {{ request('status') === 'جديد' ? 'selected' : '' }}>جديد</option>
                    <option value="تم التواصل" {{ request('status') === 'تم التواصل' ? 'selected' : '' }}>تم التواصل</option>
                </select>
            </div>

            <!-- Page Size -->
            <div class="md:col-span-2">
                <label for="per_page" class="block text-xs font-semibold text-slate-500 mb-2">عدد الصفوف</label>
                <select name="per_page" id="per_page" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 focus:border-primary-500 rounded-2xl text-sm text-slate-800 focus:outline-none transition">
                    <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 صفوف</option>
                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 صف</option>
                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 صف</option>
                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 صف</option>
                </select>
            </div>

            <!-- Action buttons -->
            <div class="md:col-span-2 flex space-x-2 space-x-reverse">
                <button type="submit" class="flex-1 py-3 bg-primary-600 hover:opacity-95 text-white font-bold text-sm rounded-2xl shadow-lg shadow-primary-500/10 transition">
                    تصفية
                </button>
                <a href="{{ route('admin.inquiries') }}" class="px-4 py-3 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-semibold rounded-2xl border border-slate-200 transition text-center flex items-center justify-center">
                    🔄
                </a>
            </div>
        </form>
    </div>

    <!-- Table Container -->
    <div class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-right text-sm">
                <thead>
                    <tr class="bg-slate-550 border-b border-slate-200 text-slate-500 font-bold">
                        <th class="p-5">#</th>
                        <th class="p-5">الاسم</th>
                        <th class="p-5">معلومات التواصل</th>
                        <th class="p-5">المدرسة</th>
                        <th class="p-5">الدورة التدريبية</th>
                        <th class="p-5">الحالة</th>
                        <th class="p-5">تاريخ التقديم</th>
                        <th class="p-5 text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($inquiries as $inquiry)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="p-5 font-bold text-slate-400">#{{ $inquiry->id }}</td>
                            <td class="p-5">
                                <div class="font-bold text-slate-800">{{ $inquiry->name ?? '—' }}</div>
                            </td>
                            <td class="p-5 space-y-1">
                                <div class="font-semibold text-slate-800">{{ $inquiry->phone }}</div>
                                <div class="text-xs text-slate-400">{{ $inquiry->email }}</div>
                            </td>
                            <td class="p-5">{{ $inquiry->school_name ?? '—' }}</td>
                            <td class="p-5">
                                <div class="font-semibold text-primary-600">{{ $inquiry->course_title ?? '—' }}</div>
                            </td>
                            <td class="p-5">
                                @if($inquiry->status === 'جديد')
                                    <span class="inline-flex items-center px-3 py-1 text-xs font-bold rounded-full bg-cgeOrange-50 text-cgeOrange-600 border border-cgeOrange-200">
                                        جديد
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 text-xs font-bold rounded-full bg-cgeGreen-50 text-cgeGreen-600 border border-cgeGreen-200">
                                        تم التواصل
                                    </span>
                                @endif
                            </td>
                            <td class="p-5 text-xs text-slate-400">
                                {{ $inquiry->created_at->format('Y-m-d H:i') }}
                            </td>
                            <td class="p-5">
                                <div class="flex items-center justify-center space-x-2 space-x-reverse">
                                    <!-- Toggle Status Button -->
                                    <form action="{{ route('admin.inquiries.toggle-status', $inquiry->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 text-xs font-semibold rounded-xl transition {{ $inquiry->status === 'جديد' ? 'bg-cgeGreen-50 hover:bg-cgeGreen-100 text-cgeGreen-700 border border-cgeGreen-200' : 'bg-cgeOrange-50 hover:bg-cgeOrange-100 text-cgeOrange-700 border border-cgeOrange-200' }}">
                                            {{ $inquiry->status === 'جديد' ? '✓ تم التواصل' : '↩ جديد' }}
                                        </button>
                                    </form>

                                    <!-- Delete Button -->
                                    <form action="{{ route('admin.inquiries.delete', $inquiry->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من رغبتك في حذف هذا الطلب؟')">
                                        @csrf
                                        <button type="submit" class="p-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl border border-rose-200 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-10 text-center text-slate-400">
                                📥 لا يوجد أي طلبات اشتراك تطابق معايير التصفية المحددة.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($inquiries->hasPages())
            <div class="p-5 border-t border-slate-100">
                {{ $inquiries->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
