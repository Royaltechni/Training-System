<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - مجموعة نمو مبدع للتدريب والاستشارات</title>
    
    <!-- Google Fonts: Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Cairo', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#f5f3ff',
                            100: '#ede9fe',
                            500: '#5B4CF0',
                            600: '#5B4CF0',
                            700: '#493adb',
                            900: '#1e1b4b',
                        },
                        secondary: '#7C6CFF',
                        accent: '#A78BFA',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #f8fafc;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="min-h-screen bg-[#F8FAFC]">

    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
        
        <!-- Left Panel: Branding & Illustration (Visible on large screens) -->
        <div class="hidden lg:flex lg:col-span-5 bg-gradient-to-tr from-[#5B4CF0] to-[#7C6CFF] p-12 text-white flex-col justify-between relative overflow-hidden">
            <!-- Background Decorative Glows -->
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-45 -left-40 w-96 h-96 bg-[#A78BFA]/30 rounded-full blur-3xl"></div>
            
            <!-- Header Brand -->
            <div class="relative z-10 flex items-center space-x-3 space-x-reverse">
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center shadow-lg backdrop-blur-md">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-black tracking-tight">مجموعة نمو مبدع</h2>
                    <p class="text-[10px] text-white/70">للتدريب والاستشارات</p>
                </div>
            </div>

            <!-- Main Feature Info with Glassmorphism -->
            <div class="relative z-10 space-y-6 my-auto">
                <div class="glass-panel p-8 rounded-3xl space-y-4 shadow-2xl">
                    <span class="inline-block text-[10px] font-bold uppercase tracking-wider bg-white/20 px-3 py-1 rounded-full">بوابة التدريب والتعلم</span>
                    <h1 class="text-3xl font-black leading-snug">نحو مستقبل تعليمي وتدريبي احترافي</h1>
                    <p class="text-sm text-white/95 leading-relaxed">
                        شريككم الموثوق في التطوير المهني والحلول الاستشارية المبتكرة. نهدف لتمكين المعلمين والمدربين بأحدث المهارات والوسائل التعليمية المعتمدة.
                    </p>
                </div>
            </div>

            <!-- Footer info -->
            <div class="relative z-10 text-xs text-white/60">
                &copy; 2026 مجموعة نمو مبدع للتدريب والاستشارات. جميع الحقوق محفوظة.
            </div>
        </div>

        <!-- Right Panel: Login Form -->
        <div class="flex items-center justify-center p-8 sm:p-12 lg:col-span-7 bg-[#F8FAFC]">
            <div class="w-full max-w-md space-y-8">
                
                <!-- Logo & Heading for Mobile -->
                <div class="flex flex-col items-center text-center lg:items-start lg:text-right">
                    <div class="lg:hidden w-14 h-14 rounded-2xl bg-gradient-to-tr from-[#5B4CF0] to-[#7C6CFF] flex items-center justify-center shadow-lg shadow-indigo-500/25 mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    
                    <h2 class="text-2xl font-black text-slate-800">تسجيل الدخول</h2>
                    <p class="text-sm text-slate-500 mt-2">مرحباً بك مجدداً! يرجى إدخال بيانات حسابك للمتابعة.</p>
                </div>

                <!-- Form Card -->
                <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-xl shadow-indigo-500/5">
                    
                    <!-- Errors -->
                    @if($errors->any())
                        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-100 text-rose-600 text-sm">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="block text-xs font-bold text-slate-500 mb-2">البريد الإلكتروني</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required placeholder="name@domain.com"
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 focus:border-primary-500 focus:bg-white rounded-2xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-4 focus:ring-primary-500/10 transition duration-150 text-left" dir="ltr">
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-bold text-slate-500 mb-2">كلمة المرور</label>
                            <input type="password" name="password" id="password" required placeholder="••••••••"
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 focus:border-primary-500 focus:bg-white rounded-2xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-4 focus:ring-primary-500/10 transition duration-150 text-left" dir="ltr">
                        </div>

                        <div class="flex items-center justify-between text-xs pt-1">
                            <label class="flex items-center text-slate-500 cursor-pointer">
                                <input type="checkbox" name="remember" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500 focus:ring-offset-white ml-2">
                                تذكرني على هذا الجهاز
                            </label>
                        </div>

                        <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-primary-600 to-indigo-500 hover:from-primary-700 hover:to-indigo-600 text-white rounded-2xl font-bold text-sm shadow-lg shadow-indigo-600/20 focus:outline-none focus:ring-2 focus:ring-primary-500/50 transition duration-150 mt-4">
                            تسجيل الدخول
                        </button>
                    </form>

                    <!-- Quick Demo Credentials -->
                    <div class="mt-8 pt-6 border-t border-slate-100 text-center">
                        <span class="text-xs font-bold text-slate-400">حسابات تجريبية سريعة للمصحح:</span>
                        <div class="grid grid-cols-2 gap-2 mt-3 text-[10px] text-slate-500">
                            <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-100 text-right">
                                <p class="font-bold text-primary-650">مدير النظام</p>
                                <p class="select-all font-mono text-[9px] mt-0.5">admin@platform.com</p>
                                <p class="text-slate-400 mt-0.5">كلمة المرور: password</p>
                            </div>
                            <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-100 text-right">
                                <p class="font-bold text-primary-650">المدرب</p>
                                <p class="select-all font-mono text-[9px] mt-0.5">trainer1@platform.com</p>
                                <p class="text-slate-400 mt-0.5">كلمة المرور: password</p>
                            </div>
                            <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-100 text-right">
                                <p class="font-bold text-primary-650">مدير مدرسة</p>
                                <p class="select-all font-mono text-[9px] mt-0.5">school1@platform.com</p>
                                <p class="text-slate-400 mt-0.5">كلمة المرور: password</p>
                            </div>
                            <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-100 text-right">
                                <p class="font-bold text-primary-650">معلم</p>
                                <p class="select-all font-mono text-[9px] mt-0.5">teacher1@platform.com</p>
                                <p class="text-slate-400 mt-0.5">كلمة المرور: password</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center text-xs text-slate-450 lg:hidden pt-4">
                    &copy; 2026 مجموعة نمو مبدع للتدريب والاستشارات.
                </div>
            </div>
        </div>

    </div>

</body>
</html>
