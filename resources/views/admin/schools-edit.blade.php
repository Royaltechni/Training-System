@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto animate-fadeIn">
    <div class="bg-slate-800/50 border border-slate-700/50 rounded-3xl p-8 shadow-xl">
        <div class="flex items-center space-x-3 space-x-reverse mb-6">
            <a href="{{ route('admin.schools') }}" class="p-2 bg-slate-700/50 hover:bg-slate-700 text-slate-300 rounded-xl transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <h3 class="text-xl font-bold text-white">تعديل بيانات المدرسة</h3>
        </div>

        <form action="{{ route('admin.schools.update', $school->id) }}" method="POST" class="space-y-5">
            @csrf
            
            <div>
                <label for="name" class="block text-xs font-semibold text-slate-400 mb-2">اسم المدرسة</label>
                <input type="text" name="name" id="name" value="{{ old('name', $school->name) }}" required
                    class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150">
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-400 mb-2">البريد الإلكتروني للمدرسة</label>
                <input type="email" name="email" id="email" value="{{ old('email', $school->email) }}" required
                    class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150 text-left" dir="ltr">
            </div>

            <div class="flex items-center space-x-3 space-x-reverse pt-4">
                <button type="submit" class="flex-1 py-3.5 bg-primary-600 hover:bg-primary-500 text-white rounded-2xl font-bold text-sm shadow-lg shadow-primary-600/30 transition duration-150">
                    تحديث البيانات
                </button>
                <a href="{{ route('admin.schools') }}" class="px-6 py-3.5 bg-slate-700/50 hover:bg-slate-700 text-slate-300 rounded-2xl font-semibold text-sm transition">
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
