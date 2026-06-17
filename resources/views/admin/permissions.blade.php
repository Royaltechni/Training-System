@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-8 animate-fadeIn">
    <!-- Header -->
    <div>
        <h2 class="text-2xl font-black text-white">إدارة صلاحيات المجموعات</h2>
        <p class="text-slate-400 text-sm mt-1">يمكنك تفعيل أو تعطيل صلاحيات الأدوار المختلفة ديناميكياً من هنا.</p>
    </div>

    <!-- Alert info -->
    <div class="p-4 rounded-2xl bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 text-xs flex items-start space-x-3 space-x-reverse">
        <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <div>
            <p class="font-bold">ملاحظة حول الصلاحيات:</p>
            <p class="mt-1 text-slate-400">عند تعطيل صلاحية ما، سيتم حجب الوظائف والروابط المرتبطة بها تلقائياً عن كافة المستخدمين المنتمين لهذا الدور، ولن يمكنهم أداء هذا الإجراء حتى يتم إعادة تفعيلها.</p>
        </div>
    </div>

    <!-- Permissions Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Trainer Permissions -->
        <div class="bg-slate-800/30 border border-slate-700/40 rounded-3xl p-6 shadow-xl space-y-4">
            <div class="flex items-center space-x-2 space-x-reverse border-b border-slate-700/50 pb-3">
                <div class="w-8 h-8 rounded-lg bg-amber-500/10 text-amber-400 flex items-center justify-center font-bold">T</div>
                <h3 class="font-bold text-white">صلاحيات المدرب</h3>
            </div>
            
            <div class="space-y-4">
                @foreach($permissions->where('role', 'trainer') as $perm)
                    <div class="flex items-center justify-between p-3 bg-slate-900/30 rounded-2xl border border-slate-800">
                        <div>
                            <span class="block text-xs font-bold text-white">
                                @if($perm->permission_name === 'upload_videos') رفع الفيديوهات
                                @elseif($perm->permission_name === 'create_courses') إنشاء الكورسات
                                @elseif($perm->permission_name === 'create_quizzes') إعداد الاختبارات
                                @else {{ $perm->permission_name }}
                                @endif
                            </span>
                            <span class="text-[9px] font-mono text-slate-500">{{ $perm->permission_name }}</span>
                        </div>
                        
                        <form action="{{ route('admin.permissions.toggle') }}" method="POST">
                            @csrf
                            <input type="hidden" name="permission_id" value="{{ $perm->id }}">
                            <button type="submit" class="px-3 py-1.5 text-xs font-bold rounded-xl border transition
                                {{ $perm->is_enabled ? 
                                    'bg-emerald-500/10 text-emerald-400 border-emerald-500/20 hover:bg-rose-500/10 hover:text-rose-400 hover:border-rose-500/20' : 
                                    'bg-rose-500/10 text-rose-400 border-rose-500/20 hover:bg-emerald-500/10 hover:text-emerald-400 hover:border-emerald-500/20' }}">
                                {{ $perm->is_enabled ? 'مفعّلة' : 'معطّلة' }}
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- School Admin Permissions -->
        <div class="bg-slate-800/30 border border-slate-700/40 rounded-3xl p-6 shadow-xl space-y-4">
            <div class="flex items-center space-x-2 space-x-reverse border-b border-slate-700/50 pb-3">
                <div class="w-8 h-8 rounded-lg bg-indigo-500/10 text-indigo-400 flex items-center justify-center font-bold">S</div>
                <h3 class="font-bold text-white">صلاحيات المدرسة</h3>
            </div>
            
            <div class="space-y-4">
                @foreach($permissions->where('role', 'school_admin') as $perm)
                    <div class="flex items-center justify-between p-3 bg-slate-900/30 rounded-2xl border border-slate-800">
                        <div>
                            <span class="block text-xs font-bold text-white">
                                @if($perm->permission_name === 'view_teachers') تصفح المعلمين
                                @elseif($perm->permission_name === 'track_progress') تتبع تقدم المدرسين
                                @elseif($perm->permission_name === 'download_certificates') تحميل الشهادات
                                @else {{ $perm->permission_name }}
                                @endif
                            </span>
                            <span class="text-[9px] font-mono text-slate-500">{{ $perm->permission_name }}</span>
                        </div>
                        
                        <form action="{{ route('admin.permissions.toggle') }}" method="POST">
                            @csrf
                            <input type="hidden" name="permission_id" value="{{ $perm->id }}">
                            <button type="submit" class="px-3 py-1.5 text-xs font-bold rounded-xl border transition
                                {{ $perm->is_enabled ? 
                                    'bg-emerald-500/10 text-emerald-400 border-emerald-500/20 hover:bg-rose-500/10 hover:text-rose-400 hover:border-rose-500/20' : 
                                    'bg-rose-500/10 text-rose-400 border-rose-500/20 hover:bg-emerald-500/10 hover:text-emerald-400 hover:border-emerald-500/20' }}">
                                {{ $perm->is_enabled ? 'مفعّلة' : 'معطّلة' }}
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Teacher Permissions -->
        <div class="bg-slate-800/30 border border-slate-700/40 rounded-3xl p-6 shadow-xl space-y-4">
            <div class="flex items-center space-x-2 space-x-reverse border-b border-slate-700/50 pb-3">
                <div class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-400 flex items-center justify-center font-bold">T</div>
                <h3 class="font-bold text-white">صلاحيات المعلم</h3>
            </div>
            
            <div class="space-y-4">
                @foreach($permissions->where('role', 'teacher') as $perm)
                    <div class="flex items-center justify-between p-3 bg-slate-900/30 rounded-2xl border border-slate-800">
                        <div>
                            <span class="block text-xs font-bold text-white">
                                @if($perm->permission_name === 'watch_videos') مشاهدة الفيديوهات
                                @elseif($perm->permission_name === 'take_quizzes') أداء الاختبار
                                @elseif($perm->permission_name === 'view_certificates') عرض الشهادات
                                @else {{ $perm->permission_name }}
                                @endif
                            </span>
                            <span class="text-[9px] font-mono text-slate-500">{{ $perm->permission_name }}</span>
                        </div>
                        
                        <form action="{{ route('admin.permissions.toggle') }}" method="POST">
                            @csrf
                            <input type="hidden" name="permission_id" value="{{ $perm->id }}">
                            <button type="submit" class="px-3 py-1.5 text-xs font-bold rounded-xl border transition
                                {{ $perm->is_enabled ? 
                                    'bg-emerald-500/10 text-emerald-400 border-emerald-500/20 hover:bg-rose-500/10 hover:text-rose-400 hover:border-rose-500/20' : 
                                    'bg-rose-500/10 text-rose-400 border-rose-500/20 hover:bg-emerald-500/10 hover:text-emerald-400 hover:border-emerald-500/20' }}">
                                {{ $perm->is_enabled ? 'مفعّلة' : 'معطّلة' }}
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
