@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-8 animate-fadeIn">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">إعدادات الهوية البصرية والمظهر</h2>
            <p class="text-slate-500 text-sm mt-1">تخصيص شعار وألوان المنصة لتناسب هويتك التجارية</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Settings Form -->
        <div class="lg:col-span-8 bg-white border border-slate-200 rounded-3xl p-8 shadow-sm space-y-6">
            <form action="{{ route('admin.branding.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Logo upload -->
                <div>
                    <h3 class="text-sm font-bold text-slate-700 mb-3">شعار المنصة (Logo)</h3>
                    <div class="flex items-center space-x-6 space-x-reverse">
                        <div class="w-24 h-24 rounded-2xl border border-slate-200 bg-slate-50 p-4 flex items-center justify-center">
                            @if(isset($logo) && $logo)
                                <img src="{{ asset($logo) }}" alt="Current Logo" class="max-h-full max-w-full object-contain">
                            @else
                                <span class="text-slate-300 text-xs">لا يوجد شعار</span>
                            @endif
                        </div>
                        <div class="flex-1 space-y-2">
                            <label class="inline-block px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold cursor-pointer border border-slate-200 transition">
                                <span>رفع شعار جديد</span>
                                <input type="file" name="logo" class="hidden" accept="image/*">
                            </label>
                            <p class="text-[10px] text-slate-400">يدعم صيغ PNG, JPG, SVG. الحد الأقصى 5 ميجابايت.</p>
                        </div>
                    </div>
                </div>

                <hr class="border-slate-100">

                <!-- Color Schemes -->
                <div>
                    <h3 class="text-sm font-bold text-slate-700 mb-4">القالب اللوني للمنصة</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Option 1: Violet Neon -->
                        <label class="relative flex flex-col p-4 bg-slate-50 border border-slate-200 rounded-2xl cursor-pointer hover:border-indigo-500/50 transition">
                            <input type="radio" name="theme_option" value="1" class="absolute top-4 left-4" {{ (isset($colors['primary']) && $colors['primary'] === '#5B4CF0') || !isset($colors) ? 'checked' : '' }}>
                            <div class="flex items-center space-x-2 space-x-reverse mb-3 pr-6">
                                <span class="w-4 h-4 rounded-full bg-[#5B4CF0]"></span>
                                <span class="text-xs font-bold text-slate-800">البنفسجي الزاهي (نمو مبدع)</span>
                            </div>
                            <div class="flex space-x-1.5 space-x-reverse">
                                <span class="w-6 h-2 rounded-full bg-[#5B4CF0]"></span>
                                <span class="w-6 h-2 rounded-full bg-[#7C6CFF]"></span>
                                <span class="w-6 h-2 rounded-full bg-[#ffffff] border border-slate-200"></span>
                            </div>
                        </label>

                        <!-- Option 2: Royal Blue -->
                        <label class="relative flex flex-col p-4 bg-slate-50 border border-slate-200 rounded-2xl cursor-pointer hover:border-blue-500/50 transition">
                            <input type="radio" name="theme_option" value="2" class="absolute top-4 left-4" {{ isset($colors['primary']) && $colors['primary'] === '#2563EB' ? 'checked' : '' }}>
                            <div class="flex items-center space-x-2 space-x-reverse mb-3 pr-6">
                                <span class="w-4 h-4 rounded-full bg-[#2563EB]"></span>
                                <span class="text-xs font-bold text-slate-800">الأزرق الملكي</span>
                            </div>
                            <div class="flex space-x-1.5 space-x-reverse">
                                <span class="w-6 h-2 rounded-full bg-[#2563EB]"></span>
                                <span class="w-6 h-2 rounded-full bg-[#3B82F6]"></span>
                                <span class="w-6 h-2 rounded-full bg-[#ffffff] border border-slate-200"></span>
                            </div>
                        </label>

                        <!-- Option 3: Emerald Green -->
                        <label class="relative flex flex-col p-4 bg-slate-50 border border-slate-200 rounded-2xl cursor-pointer hover:border-emerald-500/50 transition">
                            <input type="radio" name="theme_option" value="3" class="absolute top-4 left-4" {{ isset($colors['primary']) && $colors['primary'] === '#059669' ? 'checked' : '' }}>
                            <div class="flex items-center space-x-2 space-x-reverse mb-3 pr-6">
                                <span class="w-4 h-4 rounded-full bg-[#059669]"></span>
                                <span class="text-xs font-bold text-slate-800">الأخضر الزمردي</span>
                            </div>
                            <div class="flex space-x-1.5 space-x-reverse">
                                <span class="w-6 h-2 rounded-full bg-[#059669]"></span>
                                <span class="w-6 h-2 rounded-full bg-[#10B981]"></span>
                                <span class="w-6 h-2 rounded-full bg-[#ffffff] border border-slate-200"></span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full py-3.5 bg-primary-600 hover:opacity-90 text-white rounded-2xl font-bold text-sm shadow-lg shadow-primary-500/20 transition">
                        حفظ إعدادات المظهر
                    </button>
                </div>
            </form>
        </div>

        <!-- Preview Info Card -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-gradient-to-tr from-slate-50 to-slate-100 border border-slate-200 p-6 rounded-3xl space-y-4">
                <h4 class="font-bold text-slate-800">💡 دليل الألوان المستخدمة</h4>
                <ul class="text-xs text-slate-600 space-y-2 leading-relaxed">
                    <li>• **البنفسجي الزاهي**: اللون الافتراضي والأساسي الذي يمثل النمو المبدع والإبداع في التعلم.</li>
                    <li>• **الأزرق الملكي**: لون يبعث على الثقة والاستقرار والتطور المهني المستمر.</li>
                    <li>• **الأخضر الزمردي**: يرمز إلى التطوير والنماء والتحسين المستدام للمهارات.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
