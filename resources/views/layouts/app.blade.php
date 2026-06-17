<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة التدريب الاحترافية</title>
    
    <!-- Google Fonts: Tajawal -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Tajawal', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#f5f7ff',
                            100: '#ebf0ff',
                            500: '#6366f1', // Indigo
                            600: '#4f46e5',
                            700: '#4338ca',
                            900: '#1e1b4b',
                        },
                        dark: {
                            800: '#1e293b', // Slate 800
                            900: '#0f172a', // Slate 900
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #0f172a; /* Slate 900 for dark layout */
            color: #f8fafc;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #1e293b;
        }
        ::-webkit-scrollbar-thumb {
            background: #4f46e5;
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #6366f1;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col md:flex-row">

    <!-- Sidebar -->
    <aside class="w-full md:w-64 bg-slate-800/90 border-l border-slate-700/50 backdrop-blur-md flex flex-col justify-between shrink-0">
        <div>
            <!-- Logo & Brand -->
            <div class="p-6 border-b border-slate-700/50 flex items-center space-x-3 space-x-reverse">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-primary-600 to-indigo-400 flex items-center justify-center shadow-lg shadow-primary-500/20">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-lg font-bold tracking-tight bg-gradient-to-r from-white via-slate-100 to-primary-300 bg-clip-text text-transparent">منصة التدريب</h1>
                    <p class="text-xs text-slate-400">لوحة التحكم والتعلم</p>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="p-4 space-y-1">
                @auth
                    <!-- Super Admin Links -->
                    @if(auth()->user()->isSuperAdmin())
                        <div class="text-[10px] uppercase font-bold text-slate-500 px-3 mb-2 tracking-wider">مدير النظام</div>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-sm rounded-xl transition duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-primary-600 text-white shadow-md shadow-primary-600/30' : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                            <svg class="w-5 h-5 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"></path></svg>
                            الرئيسية
                        </a>
                        <a href="{{ route('admin.schools') }}" class="flex items-center px-4 py-3 text-sm rounded-xl transition duration-150 {{ request()->routeIs('admin.schools*') ? 'bg-primary-600 text-white shadow-md shadow-primary-600/30' : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                            <svg class="w-5 h-5 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            إدارة المدارس
                        </a>
                        <a href="{{ route('admin.users') }}" class="flex items-center px-4 py-3 text-sm rounded-xl transition duration-150 {{ request()->routeIs('admin.users*') ? 'bg-primary-600 text-white shadow-md shadow-primary-600/30' : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                            <svg class="w-5 h-5 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            إدارة الحسابات
                        </a>
                        <a href="{{ route('admin.courses') }}" class="flex items-center px-4 py-3 text-sm rounded-xl transition duration-150 {{ request()->routeIs('admin.courses*') ? 'bg-primary-600 text-white shadow-md shadow-primary-600/30' : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                            <svg class="w-5 h-5 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                            تخصيص الكورسات
                        </a>
                        <a href="{{ route('admin.permissions') }}" class="flex items-center px-4 py-3 text-sm rounded-xl transition duration-150 {{ request()->routeIs('admin.permissions*') ? 'bg-primary-600 text-white shadow-md shadow-primary-600/30' : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                            <svg class="w-5 h-5 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            إدارة الصلاحيات
                        </a>
                    @endif

                    <!-- Trainer Links -->
                    @if(auth()->user()->isTrainer())
                        <div class="text-[10px] uppercase font-bold text-slate-500 px-3 mb-2 tracking-wider">حساب المدرب</div>
                        <a href="{{ route('trainer.dashboard') }}" class="flex items-center px-4 py-3 text-sm rounded-xl transition duration-150 {{ request()->routeIs('trainer.dashboard*') || request()->routeIs('trainer.courses*') ? 'bg-primary-600 text-white shadow-md shadow-primary-600/30' : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                            <svg class="w-5 h-5 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            كورساتي التدريبية
                        </a>
                    @endif

                    <!-- School Admin Links -->
                    @if(auth()->user()->isSchoolAdmin())
                        <div class="text-[10px] uppercase font-bold text-slate-500 px-3 mb-2 tracking-wider">حساب المدرسة</div>
                        <a href="{{ route('school.dashboard') }}" class="flex items-center px-4 py-3 text-sm rounded-xl transition duration-150 {{ request()->routeIs('school.dashboard*') || request()->routeIs('school.teachers*') ? 'bg-primary-600 text-white shadow-md shadow-primary-600/30' : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                            <svg class="w-5 h-5 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            المعلمون والتقدم
                        </a>
                    @endif

                    <!-- Teacher Links -->
                    @if(auth()->user()->isTeacher())
                        <div class="text-[10px] uppercase font-bold text-slate-500 px-3 mb-2 tracking-wider">بوابة المعلم</div>
                        <a href="{{ route('teacher.dashboard') }}" class="flex items-center px-4 py-3 text-sm rounded-xl transition duration-150 {{ request()->routeIs('teacher.dashboard*') || request()->routeIs('teacher.course*') ? 'bg-primary-600 text-white shadow-md shadow-primary-600/30' : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                            <svg class="w-5 h-5 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            الدورات المتاحة
                        </a>
                    @endif
                @endauth
            </nav>
        </div>

        <!-- User profile / Logout -->
        @auth
            <div class="p-4 border-t border-slate-700/50 bg-slate-900/40">
                <div class="flex items-center space-x-3 space-x-reverse mb-3">
                    <div class="w-9 h-9 rounded-full bg-slate-700 flex items-center justify-center font-bold text-slate-300 border border-slate-600">
                        {{ mb_substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                        <span class="inline-block text-[9px] px-2 py-0.5 rounded-full bg-slate-800 text-primary-400 font-bold border border-primary-500/20">
                            @if(auth()->user()->isSuperAdmin()) مدير عام
                            @elseif(auth()->user()->isTrainer()) مدرب
                            @elseif(auth()->user()->isSchoolAdmin()) مدير مدرسة
                            @elseif(auth()->user()->isTeacher()) معلم
                            @endif
                        </span>
                    </div>
                </div>
                
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center px-4 py-2.5 text-xs font-medium text-red-400 hover:text-white bg-red-500/10 hover:bg-red-500/90 rounded-xl border border-red-500/20 hover:border-transparent transition duration-150">
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        تسجيل الخروج
                    </button>
                </form>
            </div>
        @endauth
    </aside>

    <!-- Main Content wrapper -->
    <main class="flex-1 flex flex-col min-w-0">
        <!-- Top bar -->
        <header class="h-16 bg-slate-850/80 border-b border-slate-800/80 backdrop-blur-md flex items-center justify-between px-6 shrink-0">
            <div>
                @auth
                    @if(auth()->user()->isTeacher() && auth()->user()->school)
                        <span class="text-xs text-slate-400 font-medium">الجهة التابع لها: </span>
                        <span class="text-xs text-primary-400 font-semibold bg-primary-500/10 px-2.5 py-1 rounded-full border border-primary-500/10">
                            {{ auth()->user()->school->name }}
                        </span>
                    @elseif(auth()->user()->isSchoolAdmin() && auth()->user()->school)
                        <span class="text-xs text-slate-400 font-medium">لوحة إدارة: </span>
                        <span class="text-xs text-primary-400 font-semibold bg-primary-500/10 px-2.5 py-1 rounded-full border border-primary-500/10">
                            {{ auth()->user()->school->name }}
                        </span>
                    @endif
                @endauth
            </div>
            
            <div class="flex items-center space-x-4 space-x-reverse">
                <span class="text-xs text-slate-400">{{ now()->format('Y/m/d') }}</span>
            </div>
        </header>

        <!-- Dynamic content container -->
        <section class="flex-1 p-6 overflow-y-auto">
            <!-- Alerts / Messages -->
            @if(session('success'))
                <div class="mb-6 p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center space-x-3 space-x-reverse animate-pulse">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-sm font-semibold">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 rounded-2xl bg-rose-500/10 border border-rose-500/20 text-rose-400 flex items-center space-x-3 space-x-reverse">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-sm font-semibold">{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </section>
    </main>

</body>
</html>
