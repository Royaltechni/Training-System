<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ app()->getLocale() === 'ar' ? 'مجموعة نمو مبدع للتدريب والاستشارات | منصة التدريب' : 'Nomo Mobdea Training & Consulting Group | Training Platform' }}</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ["{{ app()->getLocale() === 'ar' ? 'Cairo' : 'Outfit' }}", 'sans-serif'],
                    },
                    colors: {
                        cgeBlue: {
                            50: '#f5f3ff',
                            500: '#5B4CF0',
                            600: '#493adb',
                            700: '#3b2eb5',
                        },
                        cgeGreen: {
                            50: '#f4f3ff',
                            500: '#7C6CFF',
                            600: '#6756eb',
                            700: '#5241d6',
                        },
                        cgeOrange: {
                            50: '#faf8ff',
                            500: '#A78BFA',
                            600: '#9072e8',
                            700: '#795bd4',
                        },
                    }
                }
            }
        }
    </script>
    
    <style>
        body {
            font-family: "{{ app()->getLocale() === 'ar' ? 'Cairo' : 'Outfit' }}", sans-serif;
            scroll-behavior: smooth;
            background-color: #F8FAFC;
            color: #1e293b;
        }
        .gradient-text {
            background: linear-gradient(135deg, #5B4CF0 0%, #7C6CFF 50%, #A78BFA 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-gradient {
            background: linear-gradient(135deg, #fbfbfe 0%, #f8fafc 50%, #f1f3fe 100%);
        }
        /* Glassmorphism card styles */
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.04), 0 4px 6px -2px rgba(0, 0, 0, 0.02);
        }
        .glass-card:hover {
            border-color: rgba(91, 76, 240, 0.4);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.06), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
    </style>
</head>
<body class="hero-gradient min-h-screen flex flex-col justify-between">

    <!-- Header / Navbar -->
    <header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('landing') }}" class="flex items-center space-x-2 space-x-reverse">
                        <img src="{{ asset('logo.png') }}" alt="Logo" class="h-12 w-auto object-contain">
                    </a>
                </div>

                <!-- Navigation Links -->
                <nav class="hidden md:flex space-x-8 space-x-reverse text-sm font-semibold">
                    <a href="#hero" class="text-slate-600 hover:text-cgeBlue-500 transition">{{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home' }}</a>
                    <a href="#about" class="text-slate-600 hover:text-cgeGreen-500 transition">{{ app()->getLocale() === 'ar' ? 'نبذة عنا' : 'About Us' }}</a>
                    <a href="#services" class="text-slate-600 hover:text-cgeOrange-500 transition">{{ app()->getLocale() === 'ar' ? 'خدماتنا' : 'Services' }}</a>
                    <a href="#courses" class="text-slate-600 hover:text-cgeBlue-500 transition">{{ app()->getLocale() === 'ar' ? 'الدورات' : 'Courses' }}</a>
                    <a href="#contact" class="text-slate-600 hover:text-cgeGreen-500 transition">{{ app()->getLocale() === 'ar' ? 'اتصل بنا' : 'Contact' }}</a>
                </nav>

                <!-- Action Buttons & Language Switcher -->
                <div class="flex items-center space-x-4 space-x-reverse">
                    <!-- Language Switcher -->
                    @if(app()->getLocale() === 'ar')
                        <a href="{{ route('lang.switch', 'en') }}" class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 px-3 py-1.5 rounded-lg border border-slate-200 transition font-bold">
                            English
                        </a>
                    @else
                        <a href="{{ route('lang.switch', 'ar') }}" class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 px-3 py-1.5 rounded-lg border border-slate-200 transition font-bold">
                            العربية
                        </a>
                    @endif

                    <!-- User Actions -->
                    @auth
                        <a href="{{ auth()->user()->isSuperAdmin() ? route('admin.dashboard') : (auth()->user()->isTrainer() ? route('trainer.dashboard') : (auth()->user()->isSchoolAdmin() ? route('school.dashboard') : route('teacher.dashboard'))) }}" class="bg-gradient-to-r from-cgeBlue-600 to-cgeGreen-500 hover:opacity-90 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-md shadow-cgeBlue-500/10 transition">
                            {{ app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard' }}
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-slate-700 hover:text-slate-900 text-sm font-bold px-4 py-2 transition">
                            {{ app()->getLocale() === 'ar' ? 'تسجيل الدخول' : 'Log In' }}
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        
        <!-- Alerts / Messages -->
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center space-x-3 space-x-reverse shadow-sm">
                    <svg class="w-5 h-5 shrink-0 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-sm font-semibold">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 flex flex-col space-y-1 shadow-sm">
                    <div class="flex items-center space-x-3 space-x-reverse">
                        <svg class="w-5 h-5 shrink-0 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-sm font-bold">{{ app()->getLocale() === 'ar' ? 'فضلاً أصلح الأخطاء التالية:' : 'Please fix the following errors:' }}</span>
                    </div>
                    <ul class="text-xs list-disc list-inside pr-8">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Hero Section -->
        <section id="hero" class="relative py-16 lg:py-24 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    <div class="lg:col-span-7 text-center lg:text-start space-y-6">
                        <div class="inline-flex items-center space-x-2 space-x-reverse bg-cgeBlue-500/10 text-cgeBlue-650 px-4 py-1.5 rounded-full text-xs font-bold">
                            <span>✨</span>
                            <span>{{ app()->getLocale() === 'ar' ? 'مجموعة نمو مبدع للتدريب والاستشارات' : 'Nomo Mobdea Training & Consulting Group' }}</span>
                        </div>
                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-slate-800 tracking-tight leading-tight">
                            @if(app()->getLocale() === 'ar')
                                نبني المستقبل من خلال <span class="gradient-text">التعليم والتدريب المتميز</span>
                            @else
                                Building the Future through <span class="gradient-text">Excellent Education</span>
                            @endif
                        </h1>
                        <p class="text-base text-slate-500 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                            @if(app()->getLocale() === 'ar')
                                مجموعة نمو مبدع للتدريب والاستشارات هي مؤسسة رائدة متخصصة في تقديم البرامج التدريبية المبتكرة والحلول الاستشارية المتميزة لتطوير الكوادر البشرية وتلبية متطلبات سوق العمل.
                            @else
                                Nomo Mobdea Training & Consulting Group is a leading institution specializing in professional training, development, and innovative consulting solutions to empower individuals and organizations.
                            @endif
                        </p>
                        
                        <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4 pt-2">
                            <a href="#courses" class="bg-gradient-to-r from-cgeBlue-600 to-cgeBlue-500 hover:from-cgeBlue-700 hover:to-cgeBlue-600 text-white px-8 py-4 rounded-2xl text-base font-bold shadow-lg shadow-cgeBlue-500/20 transition text-center">
                                {{ app()->getLocale() === 'ar' ? 'استكشف الدورات' : 'Explore Courses' }}
                            </a>
                            <a href="{{ asset('profile.pdf') }}" download class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 px-8 py-4 rounded-2xl text-base font-bold transition text-center flex items-center justify-center space-x-2 space-x-reverse shadow-sm">
                                <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                <span>{{ app()->getLocale() === 'ar' ? 'تحميل البروفايل (PDF)' : 'Download Profile (PDF)' }}</span>
                            </a>
                        </div>
                    </div>
                    
                    <div class="lg:col-span-5 flex justify-center">
                        <div class="relative w-72 h-72 sm:w-96 sm:h-96">
                            <!-- Colored backdrop glows -->
                            <div class="absolute inset-0 bg-gradient-to-tr from-cgeBlue-500 via-cgeGreen-500 to-cgeOrange-500 rounded-full blur-3xl opacity-20 animate-pulse"></div>
                            
                            <!-- Logo Container -->
                            <div class="absolute inset-4 bg-white border border-slate-100 rounded-3xl p-8 flex items-center justify-center shadow-2xl">
                                <img src="{{ asset('logo.png') }}" alt="Nomo Mobdea" class="w-full h-auto object-contain">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="py-20 bg-white border-y border-slate-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-3xl font-black text-slate-800">
                        {{ app()->getLocale() === 'ar' ? 'من نحن؟' : 'Who We Are' }}
                    </h2>
                    <div class="w-24 h-1.5 bg-gradient-to-r from-cgeBlue-500 via-cgeGreen-500 to-cgeOrange-500 mx-auto mt-4 rounded-full"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- About CGE -->
                    <div class="bg-slate-50/50 border border-slate-200/60 p-8 rounded-3xl hover:border-cgeBlue-500/50 transition duration-300 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="w-12 h-12 bg-cgeBlue-500/10 text-cgeBlue-600 rounded-2xl flex items-center justify-center mb-6 text-2xl font-bold">
                                📚
                            </div>
                            <h3 class="text-lg font-bold text-slate-800 mb-4">
                                {{ app()->getLocale() === 'ar' ? 'نبذة عنا' : 'About Us' }}
                            </h3>
                            <p class="text-slate-500 text-xs leading-relaxed">
                                @if(app()->getLocale() === 'ar')
                                    مجموعة نمو مبدع للتدريب والاستشارات هي مؤسسة رائدة متخصصة في تقديم البرامج التدريبية الاحترافية والحلول الاستشارية المبتكرة. نحن ملتزمون بتمكين الأفراد والمؤسسات وتزويدهم بالمعرفة والمهارات اللازمة لتحقيق التفوق والريادة في سوق العمل.
                                @else
                                    Nomo Mobdea Training & Consulting Group is a leading institution specializing in professional training, development, and innovative consulting solutions. We are dedicated to empowering individuals and organizations with the knowledge and skills to achieve excellence in the job market.
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Mission -->
                    <div class="bg-slate-50/50 border border-slate-200/60 p-8 rounded-3xl hover:border-cgeGreen-500/50 transition duration-300 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="w-12 h-12 bg-cgeGreen-500/10 text-cgeGreen-600 rounded-2xl flex items-center justify-center mb-6 text-2xl font-bold">
                                🎯
                            </div>
                            <h3 class="text-lg font-bold text-slate-800 mb-4">
                                {{ app()->getLocale() === 'ar' ? 'مهمتنا' : 'Our Mission' }}
                            </h3>
                            <p class="text-slate-500 text-xs leading-relaxed">
                                @if(app()->getLocale() === 'ar')
                                    تتمثل رسالتنا في تمكين الأفراد والمنظمات من خلال تقديم برامج تدريب وتطوير رفيعة المستوى تعزز النمو، وتطور المهارات، وتبني النجاح المستدام وخلق تأثير دائم في مجال التدريب المهني.
                                @else
                                    Our mission is to empower individuals and organizations by providing world-class training and development programs that foster growth, enhance skills, and build sustainable success.
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Vision -->
                    <div class="bg-slate-50/50 border border-slate-200/60 p-8 rounded-3xl hover:border-cgeOrange-500/50 transition duration-300 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="w-12 h-12 bg-cgeOrange-500/10 text-cgeOrange-600 rounded-2xl flex items-center justify-center mb-6 text-2xl font-bold">
                                👁️
                            </div>
                            <h3 class="text-lg font-bold text-slate-800 mb-4">
                                {{ app()->getLocale() === 'ar' ? 'رؤيتنا' : 'Our Vision' }}
                            </h3>
                            <p class="text-slate-500 text-xs leading-relaxed">
                                @if(app()->getLocale() === 'ar')
                                    نطمح إلى مستقبل يمتلك فيه كل فرد وكل مؤسسة المهارات والمعرفة والموارد اللازمة للنجاح، وأن نكون محركاً ديناميكياً للتغيير الإيجابي والمساهمة في بناء قادة ومحترفي الغد.
                                @else
                                    We envision a future where every individual and organization has access to the skills, knowledge, and resources necessary to succeed, helping shape the leaders of tomorrow.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section id="services" class="py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-3xl font-black text-slate-800">
                        {{ app()->getLocale() === 'ar' ? 'خدماتنا المهنية' : 'Our Professional Services' }}
                    </h2>
                    <p class="text-slate-500 mt-4 text-sm">
                        @if(app()->getLocale() === 'ar')
                            نقدم مجموعة واسعة من الحلول والبرامج التدريبية المخصصة لتلبية احتياجات مختلف القطاعات.
                        @else
                            We offer a wide range of customized training programs and solutions designed to meet the needs of various sectors.
                        @endif
                    </p>
                    <div class="w-24 h-1.5 bg-gradient-to-r from-cgeBlue-500 via-cgeGreen-500 to-cgeOrange-500 mx-auto mt-4 rounded-full"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Service 1 -->
                    <div class="bg-white border border-slate-200/80 p-8 rounded-3xl hover:shadow-md transition group">
                        <div class="w-12 h-12 bg-cgeBlue-500/10 text-cgeBlue-650 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-105 transition duration-300">
                            👑
                        </div>
                        <h3 class="text-base font-bold text-slate-800 mb-2">{{ app()->getLocale() === 'ar' ? 'برامج تطوير القيادة' : 'Leadership Development Programs' }}</h3>
                        <p class="text-slate-500 text-xs leading-relaxed">
                            {{ app()->getLocale() === 'ar' ? 'إعداد القادة وبناء المهارات الإستراتيجية والإدارية المتقدمة لتمكينهم من قيادة فرق العمل بنجاح.' : 'Preparing leaders and building advanced strategic and managerial skills to successfully lead teams.' }}
                        </p>
                    </div>

                    <!-- Service 2 -->
                    <div class="bg-white border border-slate-200/80 p-8 rounded-3xl hover:shadow-md transition group">
                        <div class="w-12 h-12 bg-cgeGreen-500/10 text-cgeGreen-650 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-105 transition duration-300">
                            ⚙️
                        </div>
                        <h3 class="text-base font-bold text-slate-800 mb-2">{{ app()->getLocale() === 'ar' ? 'التدريب الفني المتخصص' : 'Specialized Technical Training' }}</h3>
                        <p class="text-slate-500 text-xs leading-relaxed">
                            {{ app()->getLocale() === 'ar' ? 'تطوير وتحديث القدرات الفنية والتكنولوجية التخصصية وفق أحدث المعايير العلمية والتقنية.' : 'Developing and updating specialized technical and technological capacities in accordance with scientific standards.' }}
                        </p>
                    </div>

                    <!-- Service 3 -->
                    <div class="bg-white border border-slate-200/80 p-8 rounded-3xl hover:shadow-md transition group">
                        <div class="w-12 h-12 bg-cgeOrange-500/10 text-cgeOrange-650 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-105 transition duration-300">
                            🎓
                        </div>
                        <h3 class="text-base font-bold text-slate-800 mb-2">{{ app()->getLocale() === 'ar' ? 'الشهادات المهنية والتأهيل' : 'Professional Certification & Qualification' }}</h3>
                        <p class="text-slate-500 text-xs leading-relaxed">
                            {{ app()->getLocale() === 'ar' ? 'برامج تأهيلية متكاملة للحصول على الشهادات المهنية الدولية المعترف بها لتعزيز المسار الوظيفي.' : 'Comprehensive qualifying programs to obtain recognized international professional certificates to boost career paths.' }}
                        </p>
                    </div>

                    <!-- Service 4 -->
                    <div class="bg-white border border-slate-200/80 p-8 rounded-3xl hover:shadow-md transition group">
                        <div class="w-12 h-12 bg-cgeBlue-500/10 text-cgeBlue-650 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-105 transition duration-300">
                            💬
                        </div>
                        <h3 class="text-base font-bold text-slate-800 mb-2">{{ app()->getLocale() === 'ar' ? 'التدريب على المهارات الشخصية' : 'Soft Skills Training' }}</h3>
                        <p class="text-slate-500 text-xs leading-relaxed">
                            {{ app()->getLocale() === 'ar' ? 'تنمية مهارات الاتصال الفعال، العمل الجماعي، وإدارة الوقت وحل المشكلات لتعزيز الفعالية الشخصية.' : 'Developing effective communication, teamwork, time management, and problem solving skills to boost personal effectiveness.' }}
                        </p>
                    </div>

                    <!-- Service 5 -->
                    <div class="bg-white border border-slate-200/80 p-8 rounded-3xl hover:shadow-md transition group">
                        <div class="w-12 h-12 bg-cgeGreen-500/10 text-cgeGreen-650 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-105 transition duration-300">
                            🏢
                        </div>
                        <h3 class="text-base font-bold text-slate-800 mb-2">{{ app()->getLocale() === 'ar' ? 'حلول التدريب المؤسسي المخصصة' : 'Customized Corporate Solutions' }}</h3>
                        <p class="text-slate-500 text-xs leading-relaxed">
                            {{ app()->getLocale() === 'ar' ? 'تصميم وبناء برامج تدريبية متكاملة خصيصاً للشركات والمؤسسات لتلبية متطلبات أعمالهم الفريدة.' : 'Designing and building customized corporate training programs explicitly to meet unique business requirements.' }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Courses Section -->
        <section id="courses" class="py-20 bg-white border-t border-slate-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-3xl font-black text-slate-800">
                        {{ app()->getLocale() === 'ar' ? 'الدورات التدريبية المسجلة' : 'Our Registered Training Courses' }}
                    </h2>
                    <p class="text-slate-500 mt-4 text-sm">
                        @if(app()->getLocale() === 'ar')
                            اختر دورتك التدريبية المفضلة وسجل الآن لبدء رحلتك التعليمية معنا.
                        @else
                            Choose your favorite course and enroll now to start your learning journey.
                        @endif
                    </p>
                    <div class="w-24 h-1.5 bg-gradient-to-r from-cgeBlue-500 via-cgeGreen-500 to-cgeOrange-500 mx-auto mt-4 rounded-full"></div>
                </div>

                @if(isset($courses) && $courses->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($courses as $course)
                            <div class="glass-card rounded-3xl overflow-hidden transition flex flex-col justify-between">
                                <div>
                                    <!-- Course Image -->
                                    <div class="h-48 w-full bg-slate-100 relative overflow-hidden flex items-center justify-center border-b border-slate-200/60">
                                        @if($course->image_path)
                                            <img src="{{ asset('storage/' . $course->image_path) }}" alt="{{ $course->title }}" class="object-cover w-full h-full">
                                        @else
                                            <div class="absolute inset-0 bg-gradient-to-tr from-slate-50 to-slate-150 flex items-center justify-center">
                                                <span class="text-slate-350 text-4xl">📖</span>
                                            </div>
                                        @endif
                                    </div>
                                    <!-- Course Info -->
                                    <div class="p-6">
                                        <h3 class="text-base font-extrabold text-slate-800 mb-2 line-clamp-1">{{ $course->title }}</h3>
                                        <p class="text-slate-500 text-xs line-clamp-3 mb-4 leading-relaxed">{{ $course->description }}</p>
                                    </div>
                                </div>
                                <div class="px-6 pb-6 pt-2 border-t border-slate-250/20 flex items-center justify-between text-xs">
                                    <span class="flex items-center space-x-1 space-x-reverse text-slate-450 font-semibold">
                                        ⏱️ <span>{{ $course->duration_hours }} {{ app()->getLocale() === 'ar' ? 'ساعة معتمدة' : 'hours' }}</span>
                                    </span>
                                    <button onclick="openRegistrationModal('{{ $course->id }}', '{{ $course->title }}')" class="text-cgeBlue-600 hover:text-cgeBlue-700 font-extrabold transition">
                                        {{ app()->getLocale() === 'ar' ? 'سجل الآن ←' : 'Enroll Now →' }}
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center p-10 bg-slate-50 border border-slate-200 rounded-3xl text-slate-400">
                        {{ app()->getLocale() === 'ar' ? 'لا يوجد دورات مسجلة حالياً بقاعدة البيانات.' : 'No registered courses available in the database right now.' }}
                    </div>
                @endif
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-3xl font-black text-slate-800">
                        {{ app()->getLocale() === 'ar' ? 'تواصل معنا' : 'Contact Us' }}
                    </h2>
                    <p class="text-slate-500 mt-4 text-sm">
                        {{ app()->getLocale() === 'ar' ? 'نحن هنا للإجابة على استفساراتك ومساعدتك في اختيار برنامجك التدريبي المناسب.' : 'We are here to answer your questions and help you choose the right training program.' }}
                    </p>
                    <div class="w-24 h-1.5 bg-gradient-to-r from-cgeBlue-500 via-cgeGreen-500 to-cgeOrange-500 mx-auto mt-4 rounded-full"></div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                    <!-- Contact Info -->
                    <div class="lg:col-span-5">
                        <div class="bg-white border border-slate-200 p-8 rounded-3xl space-y-6 shadow-sm">
                            <h3 class="text-lg font-bold text-slate-800 mb-4">
                                {{ app()->getLocale() === 'ar' ? 'معلومات الاتصال' : 'Contact Information' }}
                            </h3>
                            
                            <div class="flex items-start space-x-4 space-x-reverse">
                                <div class="w-10 h-10 bg-cgeBlue-500/10 text-cgeBlue-600 rounded-xl flex items-center justify-center shrink-0">
                                    📍
                                </div>
                                <div>
                                    <h4 class="text-slate-700 font-bold text-sm">{{ app()->getLocale() === 'ar' ? 'الموقع' : 'Location' }}</h4>
                                    <p class="text-slate-500 text-xs mt-1">Al Mazhar, Al Mazhar Markets, Dubai</p>
                                    <p class="text-slate-500 text-xs">دبي، أسواق المزهر، المزهر</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-4 space-x-reverse">
                                <div class="w-10 h-10 bg-cgeGreen-500/10 text-cgeGreen-600 rounded-xl flex items-center justify-center shrink-0">
                                    ✉️
                                </div>
                                <div>
                                    <h4 class="text-slate-700 font-bold text-sm">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email Address' }}</h4>
                                    <p class="text-slate-500 text-xs mt-1">Info@cge-group.com</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Direct Send Form -->
                    <div class="lg:col-span-7">
                        <form action="#" method="POST" class="bg-white border border-slate-200 p-8 rounded-3xl space-y-6 shadow-sm" onsubmit="event.preventDefault(); alert('{{ app()->getLocale() === 'ar' ? 'تم إرسال رسالتك بنجاح! سنتواصل معك قريباً.' : 'Your message has been sent successfully! We will contact you soon.' }}')">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label for="c_name" class="block text-xs font-semibold text-slate-500 mb-2">
                                        {{ app()->getLocale() === 'ar' ? 'الاسم الكامل' : 'Full Name' }}
                                    </label>
                                    <input type="text" id="c_name" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-800 text-sm focus:outline-none focus:border-cgeBlue-500 transition">
                                </div>
                                <div>
                                    <label for="c_email" class="block text-xs font-semibold text-slate-500 mb-2">
                                        {{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email' }}
                                    </label>
                                    <input type="email" id="c_email" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-800 text-sm focus:outline-none focus:border-cgeBlue-500 transition">
                                </div>
                            </div>
                            <div>
                                <label for="c_message" class="block text-xs font-semibold text-slate-500 mb-2">
                                    {{ app()->getLocale() === 'ar' ? 'الرسالة' : 'Message' }}
                                </label>
                                <textarea id="c_message" rows="4" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-800 text-sm focus:outline-none focus:border-cgeBlue-500 transition"></textarea>
                            </div>
                            <button type="submit" class="w-full bg-gradient-to-r from-cgeBlue-600 via-cgeGreen-600 to-cgeOrange-600 hover:opacity-90 text-white font-bold py-4 rounded-2xl shadow-md transition">
                                {{ app()->getLocale() === 'ar' ? 'إرسال الرسالة' : 'Send Message' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:flex sm:items-center sm:justify-between">
            <div class="flex justify-center sm:justify-start items-center space-x-2 space-x-reverse mb-4 sm:mb-0">
                <span class="text-xs">© 2026 مجموعة نمو مبدع للتدريب والاستشارات. جميع الحقوق محفوظة.</span>
            </div>
            <div class="flex justify-center space-x-6 space-x-reverse text-xs">
                <a href="#hero" class="hover:text-white transition">{{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home' }}</a>
                <a href="#about" class="hover:text-white transition">{{ app()->getLocale() === 'ar' ? 'نبذة عنا' : 'About Us' }}</a>
                <a href="#services" class="hover:text-white transition">{{ app()->getLocale() === 'ar' ? 'خدماتنا' : 'Services' }}</a>
                <a href="{{ asset('profile.pdf') }}" class="hover:text-white transition">{{ app()->getLocale() === 'ar' ? 'ملف البروفايل' : 'Company Profile' }}</a>
            </div>
        </div>
    </footer>

    <!-- Interactive Registration Modal -->
    <div id="registrationModal" class="fixed inset-0 z-50 overflow-y-auto hidden flex items-center justify-center p-4">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeRegistrationModal()"></div>

        <!-- Modal content -->
        <div class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-2xl max-w-lg w-full z-10 relative animate-fadeIn p-8">
            <button onclick="closeRegistrationModal()" class="absolute top-6 left-6 text-slate-400 hover:text-slate-600 text-xl font-bold">
                ✕
            </button>

            <h3 class="text-xl font-bold text-slate-800 mb-2">
                {{ app()->getLocale() === 'ar' ? 'طلب اشتراك في دورة تدريبية' : 'Course Enrollment Request' }}
            </h3>
            <p class="text-slate-500 text-xs mb-6">
                {{ app()->getLocale() === 'ar' ? 'املأ الحقول التالية للتسجيل وسيقوم فريق الدعم بالاتصال بك فوراً.' : 'Fill in the fields below to enroll, and our team will contact you shortly.' }}
            </p>

            <form action="{{ route('inquiry.store') }}" method="POST" class="space-y-4">
                @csrf
                
                <!-- Course ID and Title (Hidden / Readonly) -->
                <input type="hidden" name="course_id" id="modal_course_id">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">{{ app()->getLocale() === 'ar' ? 'الدورة التدريبية المحددة' : 'Selected Course' }}</label>
                    <input type="text" id="modal_course_title" readonly class="w-full bg-slate-100 border border-slate-200 rounded-xl px-4 py-3 text-slate-650 text-sm font-bold focus:outline-none">
                </div>

                <!-- Full Name -->
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-500 mb-1.5">{{ app()->getLocale() === 'ar' ? 'الاسم بالكامل (اختياري)' : 'Full Name (Optional)' }}</label>
                    <input type="text" name="name" id="name" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-800 text-sm focus:outline-none focus:border-cgeBlue-500 transition">
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-500 mb-1.5">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني (مطلوب)' : 'Email Address (Required)' }} *</label>
                    <input type="email" name="email" id="email" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-800 text-sm focus:outline-none focus:border-cgeBlue-500 transition text-left" dir="ltr">
                </div>

                <!-- Phone -->
                <div>
                    <label for="phone" class="block text-xs font-semibold text-slate-500 mb-1.5">{{ app()->getLocale() === 'ar' ? 'رقم الهاتف (مطلوب)' : 'Phone Number (Required)' }} *</label>
                    <input type="text" name="phone" id="phone" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-800 text-sm focus:outline-none focus:border-cgeBlue-500 transition text-left" dir="ltr">
                </div>

                <!-- School Name -->
                <div>
                    <label for="school_name" class="block text-xs font-semibold text-slate-500 mb-1.5">{{ app()->getLocale() === 'ar' ? 'اسم المدرسة التابع لها (اختياري)' : 'School Name (Optional)' }}</label>
                    <input type="text" name="school_name" id="school_name" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-800 text-sm focus:outline-none focus:border-cgeBlue-500 transition">
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-xs font-semibold text-slate-500 mb-1.5">{{ app()->getLocale() === 'ar' ? 'ملاحظات إضافية (اختياري)' : 'Additional Notes (Optional)' }}</label>
                    <textarea name="notes" id="notes" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-800 text-sm focus:outline-none focus:border-cgeBlue-500 transition"></textarea>
                </div>

                <!-- Submit -->
                <div class="pt-2">
                    <button type="submit" class="w-full bg-gradient-to-r from-cgeBlue-600 to-cgeGreen-500 hover:opacity-90 text-white font-bold py-3.5 rounded-xl shadow-lg transition">
                        {{ app()->getLocale() === 'ar' ? 'تأكيد التسجيل والطلب' : 'Confirm Registration' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JS for Registration Modal -->
    <script>
        function openRegistrationModal(courseId, courseTitle) {
            document.getElementById('modal_course_id').value = courseId;
            document.getElementById('modal_course_title').value = courseTitle;
            
            const modal = document.getElementById('registrationModal');
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeRegistrationModal() {
            const modal = document.getElementById('registrationModal');
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    </script>
</body>
</html>
