@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-8 animate-fadeIn">
    <!-- Header -->
    <div>
        <h2 class="text-2xl font-bold text-slate-800">إعدادات قالب الشهادة</h2>
        <p class="text-slate-500 text-sm mt-1">تخصيص تصميم ونصوص الشهادات الممنوحة للمدرسين بعد اجتياز الدورات</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Settings Form -->
        <div class="lg:col-span-8 bg-white border border-slate-200 rounded-3xl p-8 shadow-sm">
            <form action="{{ route('admin.certificate-settings.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Background Image Upload -->
                <div>
                    <h3 class="text-sm font-bold text-slate-700 mb-3">قالب خلفية الشهادة (Template Background)</h3>
                    <div class="flex flex-col sm:flex-row items-center gap-6">
                        <div class="w-full sm:w-48 h-32 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50 overflow-hidden flex items-center justify-center p-2">
                            @if(isset($bg) && $bg)
                                <img src="{{ asset($bg) }}" alt="Certificate Template Background" class="max-h-full max-w-full object-contain">
                            @else
                                <div class="text-center text-slate-400 p-2">
                                    <span class="text-2xl block">🖼️</span>
                                    <span class="text-[10px]">الخلفية الافتراضية نشطة</span>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1 space-y-2 text-center sm:text-right">
                            <label class="inline-block px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold cursor-pointer border border-slate-200 transition">
                                <span>تحميل خلفية مخصصة</span>
                                <input type="file" name="certificate_bg" class="hidden" accept="image/*">
                            </label>
                            <p class="text-[10px] text-slate-400">يفضل تحميل صورة بقياس عرضي (Landscape) بدقة عالية. الحد الأقصى 10 ميجابايت.</p>
                        </div>
                    </div>
                </div>

                <hr class="border-slate-100">

                <!-- Titles Customization -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="title_ar" class="block text-xs font-bold text-slate-700 mb-2">عنوان الشهادة (بالعربية)</label>
                        <input type="text" name="title_ar" id="title_ar" value="{{ old('title_ar', $title_ar) }}" required
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 focus:border-primary-500 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition">
                    </div>
                    <div>
                        <label for="title_en" class="block text-xs font-bold text-slate-700 mb-2">عنوان الشهادة (بالإنجليزية)</label>
                        <input type="text" name="title_en" id="title_en" value="{{ old('title_en', $title_en) }}" required
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 focus:border-primary-500 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition text-left" dir="ltr">
                    </div>
                </div>

                <!-- Text Customization -->
                <div class="space-y-6">
                    <div>
                        <label for="body_ar" class="block text-xs font-bold text-slate-700 mb-2">محتوى الشهادة (بالعربية)</label>
                        <textarea name="body_ar" id="body_ar" rows="5" required
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 focus:border-primary-500 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition leading-relaxed">{{ old('body_ar', $body_ar) }}</textarea>
                    </div>
                    <div>
                        <label for="body_en" class="block text-xs font-bold text-slate-700 mb-2">محتوى الشهادة (بالإنجليزية)</label>
                        <textarea name="body_en" id="body_en" rows="5" required
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 focus:border-primary-500 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition leading-relaxed text-left" dir="ltr">{{ old('body_en', $body_en) }}</textarea>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full py-3.5 bg-primary-600 hover:opacity-90 text-white rounded-2xl font-bold text-sm shadow-lg shadow-primary-500/20 transition">
                        حفظ تفاصيل قالب الشهادة
                    </button>
                </div>
            </form>
        </div>

        <!-- Help Info Card -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-gradient-to-tr from-slate-50 to-slate-100 border border-slate-200 p-6 rounded-3xl space-y-4">
                <h4 class="font-bold text-slate-800">📝 صياغة النصوص الديناميكية</h4>
                <p class="text-xs text-slate-600 leading-relaxed">
                    يمكنك استخدام المتغيرات التالية في نصوص وعناوين الشهادة ليقوم النظام باستبدالها تلقائياً بالبيانات الفعلية:
                </p>
                <div class="space-y-3 pt-2">
                    <div class="flex items-center justify-between text-xs border-b border-slate-200/60 pb-1.5">
                        <code class="bg-slate-200 text-slate-800 px-1.5 py-0.5 rounded font-mono font-bold">{name}</code>
                        <span class="text-slate-500">اسم المدرس بالكامل</span>
                    </div>
                    <div class="flex items-center justify-between text-xs border-b border-slate-200/60 pb-1.5">
                        <code class="bg-slate-200 text-slate-800 px-1.5 py-0.5 rounded font-mono font-bold">{course}</code>
                        <span class="text-slate-500">اسم الدورة التدريبية</span>
                    </div>
                    <div class="flex items-center justify-between text-xs border-b border-slate-200/60 pb-1.5">
                        <code class="bg-slate-200 text-slate-800 px-1.5 py-0.5 rounded font-mono font-bold">{school}</code>
                        <span class="text-slate-500">اسم المدرسة التابع لها</span>
                    </div>
                    <div class="flex items-center justify-between text-xs border-b border-slate-200/60 pb-1.5">
                        <code class="bg-slate-200 text-slate-800 px-1.5 py-0.5 rounded font-mono font-bold">{hours}</code>
                        <span class="text-slate-500">عدد الساعات التدريبية</span>
                    </div>
                    <div class="flex items-center justify-between text-xs border-b border-slate-200/60 pb-1.5">
                        <code class="bg-slate-200 text-slate-800 px-1.5 py-0.5 rounded font-mono font-bold">{date}</code>
                        <span class="text-slate-500">تاريخ إتمام الدورة</span>
                    </div>
                    <div class="flex items-center justify-between text-xs border-b border-slate-200/60 pb-1.5">
                        <code class="bg-slate-200 text-slate-800 px-1.5 py-0.5 rounded font-mono font-bold">{code}</code>
                        <span class="text-slate-500">كود التحقق الفريد للشهادة</span>
                    </div>
                    <div class="flex items-center justify-between text-xs border-b border-slate-200/60 pb-1.5">
                        <code class="bg-slate-200 text-slate-800 px-1.5 py-0.5 rounded font-mono font-bold">{trainer}</code>
                        <span class="text-slate-500">اسم المدرب المعتمد</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <code class="bg-slate-200 text-slate-800 px-1.5 py-0.5 rounded font-mono font-bold">{score}</code>
                        <span class="text-slate-500">الدرجة النهائية للمدرس (%)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
