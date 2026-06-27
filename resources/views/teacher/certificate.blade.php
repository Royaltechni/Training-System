@php
    $bg = \App\Models\Setting::get('certificate_bg');
    $logo = \App\Models\Setting::get('logo_path', '/logo.png');

    $title_ar = \App\Models\Setting::get('certificate_title_ar', 'شهادة إتمام برنامج تدريبي');
    $title_en = \App\Models\Setting::get('certificate_title_en', 'Certificate of Course Completion');

    $default_body_ar = 'تشهد إدارة مجموعة نمو مبدع للتدريب والاستشارات بأن المعلم / المعلمة {name} التابع لمدرسة {school} قد أكمل بنجاح واجتاز كافة المتطلبات المقررة للدورة التدريبية بعنوان {course} بمعدل حضور بلغ {hours} ساعة تدريبية معتمدة ودرجة اجتياز بلغت {score}%.';
    $default_body_en = 'This is to certify that the teacher {name} from {school} has successfully completed and passed all the requirements of the training course titled {course} with a credit of {hours} training hours and an overall score of {score}%.';

    $body_ar = \App\Models\Setting::get('certificate_body_ar', $default_body_ar);
    $body_en = \App\Models\Setting::get('certificate_body_en', $default_body_en);

    // Fetch score from course progress
    $progress = \App\Models\CourseProgress::where('user_id', $certificate->user_id)
        ->where('course_id', $certificate->course_id)
        ->first();
    $scoreVal = $progress ? ($progress->score ?? '100') : '100';

    // Replace function supporting multiple placeholders format
    $replaceVars = function($text) use ($certificate, $scoreVal) {
        $schoolName = $certificate->user->school->name ?? '—';
        $trainerName = $certificate->course->trainer->name ?? '—';
        
        $replacements = [
            '{name}' => $certificate->user->name,
            '{{name}}' => $certificate->user->name,
            '{student_name}' => $certificate->user->name,
            '{{student_name}}' => $certificate->user->name,
            
            '{course}' => $certificate->course->title,
            '{{course}}' => $certificate->course->title,
            '{course_name}' => $certificate->course->title,
            '{{course_name}}' => $certificate->course->title,
            
            '{school}' => $schoolName,
            '{{school}}' => $schoolName,
            '{school_name}' => $schoolName,
            '{{school_name}}' => $schoolName,
            
            '{hours}' => $certificate->hours,
            '{{hours}}' => $certificate->hours,
            '{duration_hours}' => $certificate->hours,
            '{{duration_hours}}' => $certificate->hours,
            
            '{date}' => $certificate->issue_date,
            '{{date}}' => $certificate->issue_date,
            '{completion_date}' => $certificate->issue_date,
            '{{completion_date}}' => $certificate->issue_date,
            
            '{code}' => $certificate->certificate_code,
            '{{code}}' => $certificate->certificate_code,
            '{certificate_code}' => $certificate->certificate_code,
            '{{certificate_code}}' => $certificate->certificate_code,
            
            '{trainer}' => $trainerName,
            '{{trainer}}' => $trainerName,
            '{trainer_name}' => $trainerName,
            '{{trainer_name}}' => $trainerName,
            
            '{score}' => $scoreVal,
            '{{score}}' => $scoreVal,
            '{grade}' => $scoreVal,
            '{{grade}}' => $scoreVal,
        ];
        return str_replace(array_keys($replacements), array_values($replacements), $text);
    };

    $rendered_body_ar = $replaceVars($body_ar);
    $rendered_body_en = $replaceVars($body_en);
    $rendered_title_ar = $replaceVars($title_ar);
    $rendered_title_en = $replaceVars($title_en);
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>شهادة اجتياز: {{ $certificate->user->name }}</title>
    
    <!-- Google Fonts: Cairo & Amiri for traditional look -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400;1,700&family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Cairo', 'sans-serif'],
                        serif: ['Amiri', 'serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }

        /* Certificate design container styles */
        .certificate-container {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
            background-size: 8px 8px;
            background-position: 0 0, 4px 4px;
        }

        /* Landscape A4 sizing for print */
        @media print {
            body {
                background-color: #ffffff;
                color: #000000;
                padding: 0;
                margin: 0;
            }
            .no-print {
                display: none !important;
            }
            .certificate-container {
                box-shadow: none !important;
                border: none !important;
                width: 100% !important;
                max-width: 100% !important;
                height: 100vh !important;
                padding: 2rem !important;
                margin: 0 !important;
                page-break-inside: avoid;
            }
            @page {
                size: landscape;
                margin: 0;
            }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-4 sm:p-8 bg-slate-100">

    @if(isset($isPublicVerify) && $isPublicVerify)
        <!-- Public Verification Banner -->
        <div class="no-print w-full max-w-5xl bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-2xl mb-6 flex items-center justify-between shadow-sm animate-fadeIn">
            <div class="flex items-center space-x-3 space-x-reverse">
                <div class="w-8 h-8 rounded-full bg-emerald-500 text-white flex items-center justify-center font-bold text-sm">✓</div>
                <div class="text-right">
                    <h4 class="text-xs font-bold">تم التحقق بنجاح من صحة الشهادة</h4>
                    <p class="text-[10px] text-emerald-600 mt-0.5">هذه شهادة معتمدة وصادرة رسمياً من مجموعة نمو مبدع للتدريب والاستشارات.</p>
                </div>
            </div>
            <span class="text-[10px] bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full font-bold">نشطة وصالحة</span>
        </div>
    @endif

    <!-- Print / Close Controls -->
    <div class="no-print w-full max-w-5xl flex items-center justify-between mb-6">
        <button onclick="window.history.back()" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-150 font-bold text-xs rounded-xl border border-slate-700 transition flex items-center">
            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
            العودة للوحة التحكم
        </button>
        
        <button onclick="window.print()" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-500 hover:from-emerald-500 hover:to-teal-400 text-white font-bold text-xs rounded-xl shadow-lg shadow-emerald-600/20 transition flex items-center">
            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 17h2a2 2 0 002-2v-5a2 2 0 00-2-2H5a2 2 0 00-2 2v5a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-3a2 2 0 00-2-2H9a2 2 0 00-2 2v3a2 2 0 002 2zm5-14a1 1 0 11-2 0 1 1 0 012 0z"></path></svg>
            طباعة الشهادة أو حفظ كـ PDF
        </button>
    </div>

    <!-- Certificate Frame -->
    <div class="certificate-container w-full max-w-5xl rounded-3xl p-10 sm:p-16 relative overflow-hidden transition duration-300"
         style="@if($bg) background-image: url('{{ asset($bg) }}'); background-size: cover; background-position: center; border: none; @else border-[16px] border-double border-[#d4af37]; background-color: #fffdf9; @endif">
        
        @if(!$bg)
            <!-- Gold corner ornaments -->
            <div class="absolute top-4 right-4 w-12 h-12 border-t-4 border-r-4 border-[#d4af37] rounded-tr-lg"></div>
            <div class="absolute top-4 left-4 w-12 h-12 border-t-4 border-l-4 border-[#d4af37] rounded-tl-lg"></div>
            <div class="absolute bottom-4 right-4 w-12 h-12 border-b-4 border-r-4 border-[#d4af37] rounded-br-lg"></div>
            <div class="absolute bottom-4 left-4 w-12 h-12 border-b-4 border-l-4 border-[#d4af37] rounded-bl-lg"></div>
        @endif

        <!-- Certificate Content -->
        <div class="flex flex-col items-center text-center space-y-8">
            
            <!-- Header Logos / Text -->
            <div class="flex flex-col items-center space-y-2">
                <div class="w-12 h-12 rounded-full flex items-center justify-center mb-2">
                    @if($logo && file_exists(public_path($logo)))
                        <img src="{{ asset($logo) }}" alt="Logo" class="max-h-full max-w-full object-contain">
                    @else
                        <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-[#d4af37] to-[#f3e5ab] flex items-center justify-center shadow-lg">
                            <svg class="w-7 h-7 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                    @endif
                </div>
                <h1 class="text-sm font-black tracking-widest text-[#d4af37] uppercase">مجموعة نمو مبدع للتدريب والاستشارات</h1>
            </div>

            <!-- Title -->
            <div class="space-y-1">
                <h2 class="text-3xl font-black text-slate-900 font-serif">{{ $rendered_title_ar }}</h2>
                <h3 class="text-lg font-bold text-slate-600 font-sans tracking-tight mt-1">{{ $rendered_title_en }}</h3>
                <div class="w-40 h-1 bg-gradient-to-r from-transparent via-[#d4af37] to-transparent mx-auto mt-2"></div>
            </div>

            <!-- Body -->
            <div class="space-y-6 max-w-3xl leading-loose text-slate-700">
                <!-- Arabic Body -->
                <p class="text-sm leading-relaxed font-medium">
                    {!! nl2br(e($rendered_body_ar)) !!}
                </p>
                
                <div class="w-20 h-px bg-slate-200 mx-auto"></div>

                <!-- English Body -->
                <p class="text-xs leading-relaxed font-sans text-slate-500" dir="ltr">
                    {!! nl2br(e($rendered_body_en)) !!}
                </p>
            </div>

            <!-- Footer Signatures & Date -->
            <div class="w-full grid grid-cols-3 gap-4 pt-8 text-xs text-slate-600">
                <!-- Signature 1 -->
                <div class="flex flex-col items-center space-y-1">
                    <p class="text-slate-400">المدرب المعتمد</p>
                    <p class="font-bold text-slate-800 font-serif">{{ $certificate->course->trainer->name ?? '—' }}</p>
                    <div class="w-24 h-px bg-slate-300 mt-4"></div>
                    <span class="text-[9px] text-slate-400">توقيع معتمد</span>
                </div>

                <!-- Gold Seal -->
                <div class="flex items-center justify-center shrink-0">
                    <div class="w-20 h-20 rounded-full border-4 border-double border-[#d4af37] bg-white flex flex-col items-center justify-center shadow-lg relative transform rotate-12">
                        <span class="text-[8px] font-bold text-[#d4af37]">نمو مبدع</span>
                        <div class="w-10 h-10 border border-dashed border-[#d4af37] rounded-full flex items-center justify-center my-0.5">
                            <span class="text-[9px] font-black text-slate-850">ختم معتمد</span>
                        </div>
                        <span class="text-[8px] font-bold text-[#d4af37]">شهادة معتمدة</span>
                    </div>
                </div>

                <!-- Signature 2 -->
                <div class="flex flex-col items-center space-y-1">
                    <p class="text-slate-400">المشرف العام للمنصة</p>
                    <p class="font-bold text-slate-800 font-serif">مجموعة نمو مبدع</p>
                    <div class="w-24 h-px bg-slate-300 mt-4"></div>
                    <span class="text-[9px] text-slate-400">توقيع معتمد</span>
                </div>
            </div>

            <!-- Verification Code / Info / QR Code -->
            <div class="w-full flex flex-col sm:flex-row justify-between items-center pt-8 border-t border-slate-200/50 text-[10px] text-slate-500 font-mono">
                <div class="flex flex-col items-center sm:items-start space-y-1.5 text-right">
                    <span>تاريخ إصدار الشهادة: {{ $certificate->issue_date }}</span>
                    <span class="bg-slate-100 text-slate-700 px-3 py-1 rounded-md border border-slate-200">كود التحقق الفريد: {{ $certificate->certificate_code }}</span>
                </div>
                <!-- QR Code Block -->
                <div class="mt-4 sm:mt-0 flex flex-col items-center">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=90x90&data={{ urlencode(route('certificate.verify', $certificate->certificate_code)) }}" alt="Verification QR Code" class="w-20 h-20 bg-white p-1 border border-slate-200 rounded-lg">
                    <span class="text-[8px] text-slate-400 mt-1">امسح للتحقق من صحة الشهادة</span>
                </div>
            </div>

        </div>

    </div>

</body>
</html>
