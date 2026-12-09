<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول | السدو</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Cairo', 'sans-serif'],
                        en: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        brand: '#6366f1',
                        creative: '#ec4899',
                        aqua: '#22d3ee',
                    }
                }
            }
        }
    </script>
    
    <style>
        body {
            background-color: #fcfaff;
            overflow-x: hidden;
            font-family: 'Cairo', sans-serif;
        }

        /* خلفية فنية جذابة جداً (Vibrant Mesh) */
        .vibrant-bg {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: -1;
            background: 
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.12) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(236, 72, 153, 0.1) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(34, 211, 238, 0.12) 0px, transparent 50%),
                radial-gradient(at 0% 100%, rgba(168, 85, 247, 0.1) 0px, transparent 50%);
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 40px 100px -20px rgba(99, 102, 241, 0.15);
        }

        .input-glow:focus {
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.15);
            border-color: #6366f1;
            background: white;
        }

        .gradient-btn {
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            transition: all 0.3s ease;
        }
        .gradient-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(99, 102, 241, 0.3);
        }

        .floating {
            animation: float 5s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(2deg); }
        }

        .text-gradient {
            background: linear-gradient(to left, #6366f1, #ec4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="vibrant-bg"></div>

    <!-- كرت تسجيل الدخول الرئيسي -->
    <div class="max-w-6xl w-full grid grid-cols-1 lg:grid-cols-12 glass-panel rounded-[3rem] overflow-hidden">
        
        <!-- القسم الجمالي الأيمن (Marketing Section) -->
        <div class="hidden lg:flex lg:col-span-5 p-12 flex-col justify-between relative overflow-hidden bg-white/30 border-l border-white/50">
            
            <div class="relative z-10">
                <a href="/" class="flex items-center gap-3">
                    <div class="w-14 h-14 bg-white rounded-2xl shadow-xl flex items-center justify-center p-3 border border-indigo-50">
                        <img src="{{ asset('logo.png') }}" alt="السدو | Al Sadu" class="max-h-full">
                    </div>
                    <div>
                        <h2 class="text-2xl font-black text-indigo-900 tracking-tighter">السدو</h2>
                        <p class="text-[10px] text-indigo-400 font-bold uppercase tracking-[0.3em]">ننسج مهارات اليوم لتعليم الغد</p>
                    </div>
                </a>
            </div>

            <div class="relative z-10 space-y-8 py-10">
                <div class="inline-flex items-center gap-2 bg-white/80 backdrop-blur px-4 py-2 rounded-full shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-aqua animate-pulse"></span>
                    <span class="text-[10px] font-black text-indigo-600 uppercase tracking-widest">منصة التدريب الذكية</span>
                </div>
                
                <h1 class="text-5xl font-black text-indigo-950 leading-[1.1]">
                    أيقظ <br> <span class="text-gradient">إمكانياتك</span> <br> الكامنة.
                </h1>
                
                <p class="text-slate-500 leading-relaxed text-sm max-w-xs">
                    منصة السدو.. نصنع المستقبل من خلال تمكين الكوادر البشرية بأحدث الأدوات التعليمية العالمية.
                </p>
            </div>

            <div class="relative z-10 flex items-center justify-between border-t border-indigo-100/50 pt-8">
                <div class="flex -space-x-3 space-x-reverse">
                    <div class="w-10 h-10 rounded-full border-2 border-white bg-indigo-100 flex items-center justify-center text-[10px] font-bold">🎓</div>
                    <div class="w-10 h-10 rounded-full border-2 border-white bg-pink-100 flex items-center justify-center text-[10px] font-bold">✨</div>
                    <div class="w-10 h-10 rounded-full border-2 border-white bg-aqua/20 flex items-center justify-center text-[10px] font-bold">🚀</div>
                </div>
                <p class="text-[10px] text-slate-400 font-bold uppercase">© 2026 Al Sadu</p>
            </div>

            <!-- شكل ديكوري عائم في الخلفية -->
            <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-indigo-200/30 rounded-full blur-3xl floating"></div>
        </div>

        <!-- قسم نموذج الدخول الأيسر (Form Section) -->
        <div class="lg:col-span-7 bg-white/20 p-8 sm:p-16 flex flex-col justify-center">
            
            <div class="max-w-md mx-auto w-full">
                <div class="mb-12 text-center lg:text-right">
                    <h2 class="text-4xl font-black text-indigo-950 mb-3">تسجيل الدخول</h2>
                    <p class="text-slate-400 font-medium">ابدأ رحلتك التعليمية الآن في بيئة ذكية وآمنة.</p>
                </div>

                @if($errors->any())
                    <div class="mb-8 p-5 bg-rose-50 border border-rose-100 rounded-[2rem] text-rose-600 text-xs animate-shake">
                        <ul class="space-y-1">
                            @foreach($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div class="space-y-2">
                        <label class="text-xs font-black text-indigo-900/60 mr-2 uppercase tracking-widest">البريد الإلكتروني</label>
                        <input type="email" name="email" id="email" required 
                            class="w-full px-7 py-5 bg-white/80 border border-indigo-50 rounded-3xl text-sm outline-none transition-all input-glow font-en" 
                            placeholder="username@nomo.com" dir="ltr">
                    </div>

                    <div class="space-y-2">
                        <div class="flex justify-between items-center px-2">
                            <label class="text-xs font-black text-indigo-900/60 uppercase tracking-widest">كلمة المرور</label>
                            <a href="#" class="text-[10px] font-bold text-indigo-600 hover:text-creative transition">فقدت كلمة المرور؟</a>
                        </div>
                        <input type="password" name="password" id="password" required 
                            class="w-full px-7 py-5 bg-white/80 border border-indigo-50 rounded-3xl text-sm outline-none transition-all input-glow font-en" 
                            placeholder="••••••••" dir="ltr">
                    </div>

                    <div class="flex items-center gap-3 px-3">
                        <input type="checkbox" name="remember" id="remember" class="w-5 h-5 rounded-lg border-indigo-100 text-brand focus:ring-brand">
                        <label for="remember" class="text-xs text-slate-500 cursor-pointer font-bold select-none">ابقني متصلاً</label>
                    </div>

                    <button type="submit" class="gradient-btn w-full py-5 text-white rounded-[2rem] font-black text-sm shadow-2xl shadow-indigo-200">
                        دخول المنصة
                    </button>
                </form>

                <!-- قسم الدخول السريع (Styled Grid) -->
                 <!-- Quick Demo Credentials -->
                    <!-- <div class="mt-8 pt-6 border-t border-slate-100 text-center">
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
                    </div> -->

            </div>
        </div>
    </div>

    <script>
        function quickFill(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password';
            
            // انيميشن خفيف للتأكيد
            const emailInput = document.getElementById('email');
            emailInput.classList.add('scale-105', 'bg-indigo-50');
            setTimeout(() => emailInput.classList.remove('scale-105', 'bg-indigo-50'), 400);
        }
    </script>

</body>
</html>