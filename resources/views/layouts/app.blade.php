@php
    $logoPath = \App\Models\Setting::get('logo_path', '/logo.png');
    $themeColors = \App\Models\Setting::get('theme_colors', [
        'primary' => '#5B4CF0',
        'primary_hover' => '#493adb',
        'sidebar_bg' => '#ffffff',
        'header_bg' => '#ffffff'
    ]);
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة السدو - منصة التدريب</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    
    <!-- Google Fonts: Cairo & Amiri -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Cairo', 'sans-serif'],
                        serif: ['Amiri', 'serif'],
                    },
                    colors: {
                        primary: {
                            50: '#f5f3ff',
                            100: '#ede9fe',
                            500: '{{ $themeColors["primary"] ?? "#5B4CF0" }}',
                            600: '{{ $themeColors["primary"] ?? "#5B4CF0" }}',
                            700: '{{ $themeColors["primary_hover"] ?? "#493adb" }}',
                            900: '#1e1b4b',
                        },
                        secondary: '#7C6CFF',
                        accent: '#A78BFA',
                        success: '#10B981',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Cairo', 'Tajawal', sans-serif;
            background: linear-gradient(135deg, #f4f7fa 0%, #e9eff5 50%, #dfe7f0 100%); /* Sophisticated light blue-lavender gradient */
            color: #1e293b;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #e2e8f0;
        }
        ::-webkit-scrollbar-thumb {
            background: {{ $themeColors["primary"] ?? "#25aae2" }};
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            opacity: 0.9;
        }

        /* Premium Light Theme System Overrides */
        .bg-slate-800\/50, 
        .bg-slate-800\/30, 
        .bg-slate-900\/40, 
        .bg-slate-850\/80, 
        .bg-slate-800,
        .bg-slate-900 {
            background-color: #ffffff !important;
            border: 1px solid #e8edf5 !important;
            box-shadow: 0 10px 25px -10px rgba(15, 23, 42, 0.04) !important;
            border-radius: 1.25rem !important;
            /* Top color strip for layout distinction */
            border-top: 4px solid {{ $themeColors["primary"] ?? "#25aae2" }} !important;
        }
        
        .bg-slate-950\/50, .bg-slate-950 {
            background-color: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
        }
        
        /* Borders */
        .border-slate-700\/50, 
        .border-slate-700\/40, 
        .border-slate-800\/80, 
        .border-slate-800, 
        .border-slate-700 {
            border-color: #e8edf5 !important;
        }

        /* Text Colors */
        .text-white, 
        .text-slate-100, 
        .text-slate-200 {
            color: #0f172a !important; /* Slate 900 */
        }
        .text-slate-350,
        .text-slate-400 {
            color: #475569 !important; /* Slate 600 */
        }
        .text-slate-300 {
            color: #334155 !important; /* Slate 700 */
        }
        .text-slate-500 {
            color: #64748b !important; /* Slate 500 */
        }

        /* Inputs, Textareas, Selects styling */
        input, select, textarea {
            background-color: #f8fafc !important;
            color: #0f172a !important;
            border: 1px solid #d1dbe8 !important;
            border-radius: 0.75rem !important;
            box-shadow: inset 0 1px 2px 0 rgba(0, 0, 0, 0.02) !important;
        }
        input:focus, select:focus, textarea:focus {
            background-color: #ffffff !important;
            border-color: {{ $themeColors["primary"] ?? "#25aae2" }} !important;
            box-shadow: 0 0 0 3px rgba(37, 170, 226, 0.15) !important;
        }
        input::placeholder, textarea::placeholder {
            color: #94a3b8 !important;
        }

        /* Tables override */
        table thead tr {
            background-color: #f8fafc !important;
            color: #1e293b !important;
            border-bottom: 2px solid #e2e8f0 !important;
        }
        table tbody tr:hover {
            background-color: #f1f5f9/50 !important;
        }
        table tbody td {
            color: #334155 !important;
        }
        .divide-slate-800 > * + * {
            border-color: #e8edf5 !important;
        }

        /* White text preservation for buttons and indicators */
        .bg-primary-600, 
        .bg-gradient-to-r, 
        .bg-gradient-to-tr,
        a.bg-primary-600,
        .bg-red-500,
        .bg-emerald-600,
        .bg-cgeBlue-600,
        .bg-cgeGreen-600,
        .bg-cgeOrange-600,
        span.bg-primary-600,
        .bg-primary-600 .text-white,
        .bg-gradient-to-r .text-white,
        .bg-gradient-to-tr .text-white,
        .text-white.bg-primary-600 {
            color: #ffffff !important;
        }
        
        /* Preserve color badges in light mode */
        .text-emerald-400 { color: #15803d !important; font-weight: 700; }
        .text-amber-400 { color: #b45309 !important; font-weight: 700; }
        .text-red-400 { color: #b91c1c !important; font-weight: 700; }
        .text-primary-400 { color: {{ $themeColors["primary"] ?? "#25aae2" }} !important; font-weight: 700; }

        .bg-indigo-500\/10 { background-color: #e0f2fe !important; color: #0369a1 !important; border: 1px solid #bae6fd; }
        .bg-amber-500\/10 { background-color: #fef3c7 !important; color: #b45309 !important; border: 1px solid #fde68a; }
        .bg-emerald-500\/10 { background-color: #d1fae5 !important; color: #15803d !important; border: 1px solid #a7f3d0; }
        .bg-rose-500\/10 { background-color: #ffe4e6 !important; color: #b91c1c !important; border: 1px solid #fecdd3; }

        /* Animation class */
        .animate-fadeIn {
            animation: fadeIn 0.4s ease-out forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col md:flex-row bg-[#dfe7f0]">

    <!-- Sidebar -->
    <aside class="w-full md:w-64 bg-white border-l border-slate-200 shadow-lg flex flex-col justify-between shrink-0">
        <div>
            <!-- Logo & Brand -->
            <div class="p-6 border-b border-slate-100 flex items-center space-x-3 space-x-reverse">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-primary-600 to-indigo-400 flex items-center justify-center shadow-lg shadow-primary-500/20 shrink-0">
                    @if($logoPath && file_exists(public_path($logoPath)))
                        <img src="{{ asset($logoPath) }}" alt="السدو | Al Sadu" class="w-7 h-7 object-contain">
                    @else
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    @endif
                </div>
                <div class="overflow-hidden">
                    <h1 class="text-sm font-black tracking-tight text-slate-800 truncate" title="منصة السدو">السدو</h1>
                    <p class="text-[9px] text-slate-400 font-medium truncate">للتدريب والاستشارات</p>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="p-4 space-y-1">
                @auth
                    <!-- Super Admin Links -->
                    @if(auth()->user()->isSuperAdmin())
                        <div class="text-[10px] uppercase font-bold text-slate-400 px-3 mb-2 tracking-wider">مدير النظام</div>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2.5 text-sm rounded-xl transition duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-primary-600 text-white shadow-md shadow-primary-600/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-semibold' }}">
                            <span class="ml-3 text-lg">📊</span>
                            الرئيسية
                        </a>
                        <a href="{{ route('admin.schools') }}" class="flex items-center px-4 py-2.5 text-sm rounded-xl transition duration-150 {{ request()->routeIs('admin.schools*') ? 'bg-primary-600 text-white shadow-md shadow-primary-600/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-semibold' }}">
                            <span class="ml-3 text-lg">🏫</span>
                            إدارة المدارس
                        </a>
                        <a href="{{ route('admin.users') }}" class="flex items-center px-4 py-2.5 text-sm rounded-xl transition duration-150 {{ request()->routeIs('admin.users*') ? 'bg-primary-600 text-white shadow-md shadow-primary-600/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-semibold' }}">
                            <span class="ml-3 text-lg">👥</span>
                            إدارة الحسابات
                        </a>
                        <a href="{{ route('admin.courses') }}" class="flex items-center px-4 py-2.5 text-sm rounded-xl transition duration-150 {{ request()->routeIs('admin.courses*') ? 'bg-primary-600 text-white shadow-md shadow-primary-600/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-semibold' }}">
                            <span class="ml-3 text-lg">📚</span>
                            تخصيص الكورسات
                        </a>
                        <a href="{{ route('admin.inquiries') }}" class="flex items-center px-4 py-2.5 text-sm rounded-xl transition duration-150 {{ request()->routeIs('admin.inquiries*') ? 'bg-primary-600 text-white shadow-md shadow-primary-600/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-semibold' }}">
                            <span class="ml-3 text-lg">📥</span>
                            طلبات الاشتراك
                        </a>
                        <a href="{{ route('admin.branding') }}" class="flex items-center px-4 py-2.5 text-sm rounded-xl transition duration-150 {{ request()->routeIs('admin.branding*') ? 'bg-primary-600 text-white shadow-md shadow-primary-600/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-semibold' }}">
                            <span class="ml-3 text-lg">🎨</span>
                            الهوية والمظهر
                        </a>
                        <a href="{{ route('admin.certificate-settings') }}" class="flex items-center px-4 py-2.5 text-sm rounded-xl transition duration-150 {{ request()->routeIs('admin.certificate-settings*') ? 'bg-primary-600 text-white shadow-md shadow-primary-600/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-semibold' }}">
                            <span class="ml-3 text-lg">📜</span>
                            إعدادات الشهادة
                        </a>
                        <a href="{{ route('admin.permissions') }}" class="flex items-center px-4 py-2.5 text-sm rounded-xl transition duration-150 {{ request()->routeIs('admin.permissions*') ? 'bg-primary-600 text-white shadow-md shadow-primary-600/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-semibold' }}">
                            <span class="ml-3 text-lg">🔑</span>
                            إدارة الصلاحيات
                        </a>
                    @endif

                    <!-- Trainer Links -->
                    @if(auth()->user()->isTrainer())
                        <div class="text-[10px] uppercase font-bold text-slate-400 px-3 mb-2 tracking-wider">حساب المدرب</div>
                        <a href="{{ route('trainer.dashboard') }}" class="flex items-center px-4 py-3 text-sm rounded-xl transition duration-150 {{ request()->routeIs('trainer.dashboard*') || request()->routeIs('trainer.courses*') ? 'bg-primary-600 text-white shadow-md shadow-primary-600/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-semibold' }}">
                            <span class="ml-3 text-lg">📖</span>
                            كورساتي التدريبية
                        </a>
                    @endif

                    <!-- School Admin Links -->
                    @if(auth()->user()->isSchoolAdmin())
                        <div class="text-[10px] uppercase font-bold text-slate-400 px-3 mb-2 tracking-wider">حساب المدرسة</div>
                        <a href="{{ route('school.dashboard') }}" class="flex items-center px-4 py-3 text-sm rounded-xl transition duration-150 {{ request()->routeIs('school.dashboard*') || request()->routeIs('school.teachers*') ? 'bg-primary-600 text-white shadow-md shadow-primary-600/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-semibold' }}">
                            <span class="ml-3 text-lg">🧑‍🏫</span>
                            المعلمون والتقدم
                        </a>
                    @endif

                    <!-- Teacher Links -->
                    @if(auth()->user()->isTeacher())
                        <div class="text-[10px] uppercase font-bold text-slate-400 px-3 mb-2 tracking-wider">بوابة المعلم</div>
                        <a href="{{ route('teacher.dashboard') }}" class="flex items-center px-4 py-3 text-sm rounded-xl transition duration-150 {{ request()->routeIs('teacher.dashboard*') || request()->routeIs('teacher.course*') ? 'bg-primary-600 text-white shadow-md shadow-primary-600/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-semibold' }}">
                            <span class="ml-3 text-lg">💡</span>
                            الدورات المتاحة
                        </a>
                    @endif
                @endauth
            </nav>
        </div>

        <!-- Sidebar Footer spacer -->
        <div class="p-4 border-t border-slate-100 text-center text-[9px] text-slate-400">
            &copy; 2026 منصة السدو
        </div>
    </aside>

    <!-- Main Content wrapper -->
    <main class="flex-1 flex flex-col min-w-0">
        <!-- Top bar -->
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 shrink-0 shadow-sm">
            <div>
                @auth
                    @if(auth()->user()->isTeacher() && auth()->user()->school)
                        <span class="text-xs text-slate-400 font-medium">الجهة التابع لها: </span>
                        <span class="text-xs text-primary-650 font-bold bg-primary-50 px-2.5 py-1 rounded-full border border-primary-100">
                            {{ auth()->user()->school->name }}
                        </span>
                    @elseif(auth()->user()->isSchoolAdmin() && auth()->user()->school)
                        <span class="text-xs text-slate-400 font-medium">لوحة إدارة: </span>
                        <span class="text-xs text-primary-650 font-bold bg-primary-50 px-2.5 py-1 rounded-full border border-primary-100">
                            {{ auth()->user()->school->name }}
                        </span>
                    @endif
                @endauth
            </div>
            
            <div class="flex items-center space-x-4 space-x-reverse">
                <span class="text-xs text-slate-400 font-bold">{{ now()->format('Y/m/d') }}</span>
                
                @auth
                    <!-- Profile & Logout Dropdown -->
                    <div class="relative" id="profile-dropdown-container">
                        <button onclick="toggleProfileDropdown()" class="flex items-center space-x-2 space-x-reverse focus:outline-none bg-slate-50 hover:bg-slate-100 p-1.5 pr-3 rounded-full border border-slate-200 transition duration-150">
                            <span class="text-xs font-semibold text-slate-700 max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                            <div class="w-8 h-8 rounded-full bg-primary-600 text-white flex items-center justify-center font-bold text-sm shadow-sm">
                                {{ mb_substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        
                        <!-- Dropdown Menu -->
                        <div id="profile-dropdown-menu" class="hidden absolute left-0 mt-2 w-48 bg-white border border-slate-200 rounded-2xl shadow-xl z-50 animate-fadeIn py-2" style="transform-origin: top left;">
                            <div class="px-4 py-2 border-b border-slate-100">
                                <p class="text-xs font-bold text-slate-800 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-[10px] text-slate-400 truncate mt-0.5">
                                    @if(auth()->user()->isSuperAdmin()) مدير عام
                                    @elseif(auth()->user()->isTrainer()) مدرب
                                    @elseif(auth()->user()->isSchoolAdmin()) مدير مدرسة
                                    @elseif(auth()->user()->isTeacher()) معلم
                                    @endif
                                </p>
                            </div>
                            <a href="#" onclick="alert('الملف الشخصي متوفر قريباً')" class="flex items-center px-4 py-2 text-xs text-slate-650 hover:bg-slate-50 hover:text-slate-800 font-semibold transition">
                                <span class="ml-2">👤</span> الملف الشخصي
                            </a>
                            <a href="#" onclick="alert('الإعدادات متوفرة قريباً')" class="flex items-center px-4 py-2 text-xs text-slate-650 hover:bg-slate-50 hover:text-slate-800 font-semibold transition">
                                <span class="ml-2">⚙️</span> الإعدادات
                            </a>
                            <hr class="border-slate-100 my-1">
                            <form action="{{ route('logout') }}" method="POST" class="w-full">
                                @csrf
                                <button type="submit" class="w-full flex items-center px-4 py-2 text-xs text-red-500 hover:bg-red-50 font-bold transition" style="color: #ef4444 !important;">
                                    <span class="ml-2">🚪</span> تسجيل الخروج
                                </button>
                            </form>
                        </div>
                    </div>
                @endauth
            </div>
        </header>

        <!-- Dynamic content container -->
        <section class="flex-1 p-6 overflow-y-auto">
            <!-- Alerts / Messages -->
            @if(session('success'))
                <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-250 text-emerald-700 flex items-center space-x-3 space-x-reverse animate-pulse">
                    <svg class="w-5 h-5 shrink-0 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-sm font-semibold">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-250 text-rose-700 flex items-center space-x-3 space-x-reverse">
                    <svg class="w-5 h-5 shrink-0 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-sm font-semibold">{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </section>
    </main>

    <script>
        function toggleProfileDropdown() {
            const menu = document.getElementById('profile-dropdown-menu');
            if (menu) {
                menu.classList.toggle('hidden');
            }
        }
        
        // Close dropdown when clicking outside
        window.addEventListener('click', function(e) {
            const container = document.getElementById('profile-dropdown-container');
            const menu = document.getElementById('profile-dropdown-menu');
            if (container && !container.contains(e.target) && menu) {
                menu.classList.add('hidden');
            }
        });
    </script>
</body>
</html>
