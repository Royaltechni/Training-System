@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fadeIn">
    <!-- List of Users -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-slate-800/30 border border-slate-700/40 rounded-3xl p-6 shadow-xl">
            <h3 class="text-lg font-bold text-white mb-4">إدارة الحسابات المسجلة</h3>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-right text-slate-300">
                    <thead class="text-xs text-slate-400 border-b border-slate-700/50 bg-slate-800/40">
                        <tr>
                            <th class="px-4 py-3">الاسم</th>
                            <th class="px-4 py-3">البريد الإلكتروني</th>
                            <th class="px-4 py-3">الدور</th>
                            <th class="px-4 py-3">المدرسة التابعة</th>
                            <th class="px-4 py-3 text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-850">
                        @forelse($users as $user)
                            <tr class="hover:bg-slate-800/20 transition">
                                <td class="px-4 py-4 font-semibold text-white">{{ $user->name }}</td>
                                <td class="px-4 py-4 font-mono text-xs text-slate-400">{{ $user->email }}</td>
                                <td class="px-4 py-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold 
                                        {{ $user->role === 'super_admin' ? 'bg-rose-500/10 text-rose-400 border border-rose-500/10' : 
                                           ($user->role === 'trainer' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/10' : 
                                           ($user->role === 'school_admin' ? 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/10' : 
                                            'bg-emerald-500/10 text-emerald-400 border border-emerald-500/10')) }}">
                                        @if($user->role === 'super_admin') Super Admin
                                        @elseif($user->role === 'trainer') Trainer
                                        @elseif($user->role === 'school_admin') School Director
                                        @elseif($user->role === 'teacher') Teacher
                                        @endif
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-xs text-slate-400">
                                    {{ $user->school->name ?? '—' }}
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <div class="flex items-center justify-center space-x-2 space-x-reverse">
                                        <!-- Edit -->
                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="p-2 bg-blue-500/10 hover:bg-blue-500/90 text-blue-400 hover:text-white rounded-xl border border-blue-500/10 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>
                                        <!-- Delete -->
                                        @if($user->id !== auth()->id())
                                            <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا الحساب؟')">
                                                @csrf
                                                <button type="submit" class="p-2 bg-rose-500/10 hover:bg-rose-500/90 text-rose-400 hover:text-white rounded-xl border border-rose-500/10 transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-slate-500">لا يوجد مستخدمون مسجلون بعد.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Create User Form -->
    <div class="space-y-6">
        <div class="bg-slate-800/50 border border-slate-700/50 rounded-3xl p-6 shadow-xl sticky top-6">
            <h3 class="text-lg font-bold text-white mb-6">إنشاء حساب جديد</h3>
            
            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-400 mb-2">اسم المستخدم</label>
                    <input type="text" name="name" id="name" required placeholder="مثال: يوسف الحربي"
                        class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150">
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-400 mb-2">البريد الإلكتروني</label>
                    <input type="email" name="email" id="email" required placeholder="name@domain.com"
                        class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150 text-left" dir="ltr">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-400 mb-2">كلمة المرور</label>
                    <input type="password" name="password" id="password" required placeholder="••••••••"
                        class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150 text-left" dir="ltr">
                </div>

                <div>
                    <label for="role" class="block text-xs font-semibold text-slate-400 mb-2">الدور الوظيفي</label>
                    <select name="role" id="role" required onchange="toggleSchoolField()"
                        class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150">
                        <option value="teacher" selected>معلم (Teacher)</option>
                        <option value="school_admin">مدير مدرسة (School Admin)</option>
                        <option value="trainer">مدرب (Trainer)</option>
                        <option value="super_admin">مدير نظام (Super Admin)</option>
                    </select>
                </div>

                <!-- School selection - conditionally visible -->
                <div id="school-container">
                    <label for="school_id" class="block text-xs font-semibold text-slate-400 mb-2">المدرسة التابع لها</label>
                    <select name="school_id" id="school_id"
                        class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150">
                        <option value="">— اختر المدرسة —</option>
                        @foreach($schools as $school)
                            <option value="{{ $school->id }}">{{ $school->name }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="w-full py-3.5 bg-primary-600 hover:bg-primary-500 text-white rounded-2xl font-bold text-sm shadow-lg shadow-primary-600/30 transition duration-150">
                    إنشاء الحساب
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleSchoolField() {
        const role = document.getElementById('role').value;
        const container = document.getElementById('school-container');
        const schoolSelect = document.getElementById('school_id');
        
        if (role === 'teacher' || role === 'school_admin') {
            container.style.display = 'block';
            schoolSelect.required = true;
        } else {
            container.style.display = 'none';
            schoolSelect.required = false;
            schoolSelect.value = '';
        }
    }
    // Run on startup
    document.addEventListener('DOMContentLoaded', toggleSchoolField);
</script>
@endsection
