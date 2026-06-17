<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - منصة التدريب</title>
    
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
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            900: '#1e1b4b',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #0f172a;
            color: #f8fafc;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-slate-900 via-slate-950 to-black">

    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="flex flex-col items-center mb-8">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-primary-600 to-indigo-400 flex items-center justify-center shadow-2xl shadow-primary-500/30 mb-4">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <h1 class="text-2xl font-black bg-gradient-to-r from-white via-slate-100 to-primary-300 bg-clip-text text-transparent">منصة التدريب الوطنية</h1>
            <p class="text-sm text-slate-400 mt-2">نظام التطوير المستمر للكادر التعليمي</p>
        </div>

        <!-- Card -->
        <div class="bg-slate-900/60 border border-slate-800/80 rounded-3xl p-8 shadow-2xl backdrop-blur-xl">
            <h2 class="text-xl font-bold text-white mb-6 text-center">تسجيل الدخول إلى حسابك</h2>

            <!-- Errors -->
            @if($errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-rose-500/10 border border-rose-500/20 text-rose-400 text-sm">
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
                    <label for="email" class="block text-xs font-semibold text-slate-400 mb-2">البريد الإلكتروني</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required placeholder="yourname@domain.com"
                        class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150 text-left" dir="ltr">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-400 mb-2">كلمة المرور</label>
                    <input type="password" name="password" id="password" required placeholder="••••••••"
                        class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition duration-150 text-left" dir="ltr">
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center text-slate-400 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded bg-slate-950 border-slate-800 text-primary-600 focus:ring-primary-500 focus:ring-offset-slate-900 ml-2">
                        تذكرني على هذا الجهاز
                    </label>
                </div>

                <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-primary-600 to-indigo-500 hover:from-primary-500 hover:to-indigo-400 text-white rounded-2xl font-bold text-sm shadow-lg shadow-primary-600/30 focus:outline-none focus:ring-2 focus:ring-primary-500/50 transition duration-150 mt-2">
                    تسجيل الدخول
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-slate-800/80 text-center">
                <span class="text-xs text-slate-500">حسابات تجريبية سريعة للمصحح:</span>
                <div class="grid grid-cols-2 gap-2 mt-3 text-[10px] text-slate-400">
                    <div class="bg-slate-950/30 p-2 rounded-xl border border-slate-800">
                        <p class="font-bold text-primary-400">مدير النظام</p>
                        <p class="select-all">admin@platform.com</p>
                        <p>كلمة المرور: password</p>
                    </div>
                    <div class="bg-slate-950/30 p-2 rounded-xl border border-slate-800">
                        <p class="font-bold text-primary-400">المدرب</p>
                        <p class="select-all">trainer1@platform.com</p>
                        <p>كلمة المرور: password</p>
                    </div>
                    <div class="bg-slate-950/30 p-2 rounded-xl border border-slate-800">
                        <p class="font-bold text-primary-400">مدير مدرسة</p>
                        <p class="select-all">school1@platform.com</p>
                        <p>كلمة المرور: password</p>
                    </div>
                    <div class="bg-slate-950/30 p-2 rounded-xl border border-slate-800">
                        <p class="font-bold text-primary-400">معلم</p>
                        <p class="select-all">teacher1@platform.com</p>
                        <p>كلمة المرور: password</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
