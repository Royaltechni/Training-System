@extends('layouts.app')

@section('content')
<div class="space-y-8 animate-fadeIn">
    <!-- Breadcrumb Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-4 border-b border-slate-800">
        <div class="flex items-center space-x-3 space-x-reverse">
            <a href="{{ route('trainer.dashboard') }}" class="p-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <div>
                <h2 class="text-xl font-bold text-white">إدارة محتوى الكورس</h2>
                <p class="text-slate-400 text-xs mt-1">تعديل الدورة: <span class="text-primary-400 font-semibold">{{ $course->title }}</span></p>
            </div>
        </div>
    </div>

    <!-- Course Edit Form -->
    <div class="bg-slate-800/30 border border-slate-700/40 rounded-3xl p-6 shadow-xl">
        <h3 class="text-base font-bold text-white mb-4">تحديث تفاصيل الكورس الرئيسية</h3>
        <form action="{{ route('trainer.courses.update', $course->id) }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @csrf
            <div>
                <label for="title" class="block text-xs font-semibold text-slate-400 mb-2">عنوان الكورس</label>
                <input type="text" name="title" id="title" value="{{ old('title', $course->title) }}" required
                    class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition">
            </div>

            <div>
                <label for="duration_hours" class="block text-xs font-semibold text-slate-400 mb-2">عدد الساعات المعتمدة في الشهادة</label>
                <input type="number" name="duration_hours" id="duration_hours" value="{{ old('duration_hours', $course->duration_hours) }}" required min="1"
                    class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition text-left" dir="ltr">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-400 mb-2">إجراء</label>
                <button type="submit" class="w-full py-3 bg-primary-600 hover:bg-primary-500 text-white rounded-2xl font-bold text-sm shadow-lg shadow-primary-600/30 transition">
                    تحديث بيانات الكورس
                </button>
            </div>

            <div class="md:col-span-3 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="description" class="block text-xs font-semibold text-slate-400 mb-2">وصف الكورس</label>
                    <textarea name="description" id="description" required rows="3"
                        class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition">{{ $course->description }}</textarea>
                </div>
                <div>
                    <label for="details" class="block text-xs font-semibold text-slate-400 mb-2">تفاصيل المحتوى (منهج الكورس)</label>
                    <textarea name="details" id="details" rows="3"
                        class="w-full px-4 py-3 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-2xl text-sm text-white focus:outline-none focus:ring-2 focus:ring-primary-500/20 transition">{{ $course->details }}</textarea>
                </div>
            </div>
        </form>
    </div>

    <!-- Videos and Quiz builder grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Video Management -->
        <div class="space-y-6">
            <div class="bg-slate-800/30 border border-slate-700/40 rounded-3xl p-6 shadow-xl">
                <h3 class="text-base font-bold text-white mb-6">مكتبة فيديوهات الكورس</h3>

                @if(auth()->user()->hasPermission('upload_videos'))
                    <!-- Add Video Form -->
                    <form id="video-upload-form" data-bunny-url="{{ route('trainer.bunny.store', $course->id) }}" data-course="{{ $course->id }}" action="{{ route('trainer.videos.store', $course->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 mb-8 p-4 bg-slate-900/40 border border-slate-800 rounded-2xl">
                        @csrf
                        <h4 class="text-xs font-bold text-primary-400">إضافة فيديو جديد</h4>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div class="col-span-2">
                                <label for="video_title" class="block text-[10px] font-semibold text-slate-400 mb-1">اسم/عنوان الفيديو</label>
                                <input type="text" name="title" id="video_title" required placeholder="مثال: الدرس الأول: الواجهات الرسومية"
                                    class="w-full px-3 py-2 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-xl text-xs text-white placeholder-slate-600 focus:outline-none">
                            </div>
                            
                            <div>
                                <label for="video_type" class="block text-[10px] font-semibold text-slate-400 mb-1">طريقة الرفع</label>
                                <select name="video_type" id="video_type" required onchange="toggleVideoSource()"
                                    class="w-full px-3 py-2 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-xl text-xs text-white focus:outline-none">
                                    <option value="url" selected>رابط خارجي (Vimeo / MP4 / Youtube)</option>
                                    <option value="file">رفع ملف محلي (MP4 / WebM)</option>
                                    <option value="bunny" @disabled(!app(\App\Services\BunnyStream::class)->configured())>رفع فيديو كبير إلى Bunny Stream</option>
                                </select>
                            </div>

                            <div>
                                <label for="duration_seconds" class="block text-[10px] font-semibold text-slate-400 mb-1">مدة الفيديو (بالثواني)</label>
                                <input type="number" name="duration_seconds" id="duration_seconds" required min="1" placeholder="مثال: 180"
                                    class="w-full px-3 py-2 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-xl text-xs text-white placeholder-slate-600 focus:outline-none text-left" dir="ltr">
                            </div>

                            <!-- URL Input -->
                            <div class="col-span-2" id="video-url-container">
                                <label for="video_url" class="block text-[10px] font-semibold text-slate-400 mb-1">رابط الفيديو (URL)</label>
                                <input type="url" name="video_url" id="video_url" placeholder="https://domain.com/video.mp4"
                                    class="w-full px-3 py-2 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-xl text-xs text-white placeholder-slate-600 focus:outline-none text-left" dir="ltr">
                            </div>

                            <!-- File Input -->
                            <div class="col-span-2 hidden" id="video-file-container">
                                <label for="video_file" id="video-file-label" class="block text-[10px] font-semibold text-slate-400 mb-1">اختر ملف الفيديو (الحد الأقصى 50MB للرفع المحلي)</label>
                                <input type="file" name="video_file" id="video_file" accept="video/*"
                                    class="w-full px-3 py-1.5 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-xl text-xs text-white placeholder-slate-600 focus:outline-none">
                            </div>
                        </div>

                        @unless(app(\App\Services\BunnyStream::class)->configured())
                            <p class="text-xs text-amber-400">رفع الفيديوهات الكبيرة متاح بعد تفعيل خدمة Bunny Stream بواسطة مدير المنصة.</p>
                        @endunless
                        <p id="bunny-upload-status" role="status" aria-live="polite" class="text-xs text-primary-400"></p>
                        <progress id="bunny-upload-progress" max="100" value="0" class="hidden w-full"></progress>
                        <button id="bunny-upload-pause" type="button" class="hidden text-xs text-amber-400">إيقاف مؤقت</button>
                        <button type="submit" class="w-full py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-xs font-bold transition">
                            حفظ وإضافة الفيديو
                        </button>
                    </form>
                @else
                    <div class="mb-6 p-4 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 text-xs">
                        تم تعطيل صلاحية رفع الفيديوهات من قبل مدير النظام.
                    </div>
                @endif

                <!-- List of Videos -->
                <div class="space-y-3">
                    <h4 class="text-xs font-bold text-slate-400 border-b border-slate-700/50 pb-2">فيديوهات الكورس الحالية</h4>
                    @forelse($course->videos as $video)
                        <div class="flex items-center justify-between p-3.5 bg-slate-900/40 border border-slate-850 rounded-2xl hover:border-slate-700 transition">
                            <div class="flex items-center space-x-3 space-x-reverse overflow-hidden">
                                <span class="w-7 h-7 bg-slate-800 text-xs font-bold rounded-lg flex items-center justify-center shrink-0 text-slate-400 border border-slate-700">{{ $video->sort_order }}</span>
                                <div class="overflow-hidden">
                                    <span class="block text-xs font-bold text-white truncate">{{ $video->title }}</span>
                                    @if($video->bunny_video_id)
                                        <span class="text-xs text-primary-400" data-bunny-status="{{ route('trainer.bunny.status', $video) }}" data-state="{{ $video->stream_status }}">
                                            {{ ['ready' => 'جاهز للمشاهدة', 'uploading' => 'في انتظار اكتمال الرفع', 'processing' => 'جارٍ تجهيز الفيديو', 'failed' => 'فشل تجهيز الفيديو؛ احذفه وأعد الرفع'][$video->stream_status] ?? 'جارٍ التجهيز' }}
                                        </span>
                                    @endif
                                    <span class="text-[10px] text-slate-500 truncate block mt-0.5" dir="ltr">{{ $video->video_path }}</span>
                                </div>
                            </div>
                            
                            <div class="flex items-center space-x-2 space-x-reverse shrink-0">
                                <span class="text-[10px] font-mono font-bold bg-slate-850 text-slate-400 px-2 py-0.5 rounded border border-slate-800">
                                    {{ floor($video->duration_seconds / 60) }}:{{ sprintf('%02d', $video->duration_seconds % 60) }} دقيقة
                                </span>
                                
                                @if(auth()->user()->hasPermission('upload_videos'))
                                    <form action="{{ route('trainer.videos.delete', $video->id) }}" method="POST" onsubmit="return confirm('هل تريد حذف هذا الفيديو؟')">
                                        @csrf
                                        <button type="submit" class="p-1.5 text-rose-400 hover:bg-rose-500 hover:text-white rounded-lg transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 text-center py-6">لم يتم إضافة أي فيديو لهذا الكورس بعد.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Quiz Builder -->
        <div class="space-y-6">
            <div class="bg-slate-800/30 border border-slate-700/40 rounded-3xl p-6 shadow-xl">
                <h3 class="text-base font-bold text-white mb-6">إعدادات اختبار نهاية الكورس</h3>

                @if(auth()->user()->hasPermission('create_quizzes'))
                    <!-- Quiz Setting (Score) -->
                    <form action="{{ route('trainer.quizzes.store', $course->id) }}" method="POST" class="flex items-end space-x-4 space-x-reverse border-b border-slate-750 pb-6 mb-6">
                        @csrf
                        <div class="flex-1">
                            <label for="passing_percentage" class="block text-xs font-semibold text-slate-400 mb-2">نسبة النجاح المطلوبة للشهادة (%)</label>
                            <input type="number" name="passing_percentage" id="passing_percentage" value="{{ $course->quiz->passing_percentage ?? 70 }}" required min="10" max="100"
                                class="w-full px-4 py-2 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-xl text-xs text-white text-left" dir="ltr">
                        </div>
                        <button type="submit" class="px-5 py-2.5 bg-primary-600 hover:bg-primary-500 text-white rounded-xl text-xs font-bold transition">
                            حفظ النسبة
                        </button>
                    </form>

                    <!-- Add Question Form (only if quiz is initialized) -->
                    @if($course->quiz)
                        <form action="{{ route('trainer.questions.store', $course->quiz->id) }}" method="POST" class="space-y-4 mb-8 p-4 bg-slate-900/40 border border-slate-800 rounded-2xl">
                            @csrf
                            <h4 class="text-xs font-bold text-primary-400">إضافة سؤال جديد للاختبار</h4>

                            <div>
                                <label for="question_text" class="block text-[10px] font-semibold text-slate-400 mb-1">نص السؤال</label>
                                <textarea name="question_text" id="question_text" required rows="2" placeholder="اكتب السؤال هنا..."
                                    class="w-full px-3 py-2 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-xl text-xs text-white focus:outline-none"></textarea>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="question_type" class="block text-[10px] font-semibold text-slate-400 mb-1">نوع السؤال</label>
                                    <select name="type" id="question_type" required onchange="toggleQuestionOptions()"
                                        class="w-full px-3 py-2 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-xl text-xs text-white focus:outline-none">
                                        <option value="multiple_choice" selected>اختيار من متعدد (Multiple Choice)</option>
                                        <option value="true_false">صح أو خطأ (True / False)</option>
                                    </select>
                                </div>

                                <!-- Correct Answer selector (T/F) -->
                                <div id="correct-answer-tf-container" class="hidden">
                                    <label for="correct_answer_tf" class="block text-[10px] font-semibold text-slate-400 mb-1">الإجابة الصحيحة</label>
                                    <select name="correct_answer_tf" id="correct_answer_tf"
                                        class="w-full px-3 py-2 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-xl text-xs text-white focus:outline-none">
                                        <option value="صح">صح</option>
                                        <option value="خطأ">خطأ</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Multiple Choice Options -->
                            <div class="space-y-2" id="mc-options-container">
                                <span class="block text-[10px] font-semibold text-slate-400">الخيارات الأربعة للاختيار من متعدد:</span>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <input type="text" name="options[]" id="opt_0" placeholder="الخيار الأول (أ)" class="w-full px-3 py-2 bg-slate-950/50 border border-slate-800 rounded-xl text-xs text-white">
                                    </div>
                                    <div>
                                        <input type="text" name="options[]" id="opt_1" placeholder="الخيار الثاني (ب)" class="w-full px-3 py-2 bg-slate-950/50 border border-slate-800 rounded-xl text-xs text-white">
                                    </div>
                                    <div>
                                        <input type="text" name="options[]" id="opt_2" placeholder="الخيار الثالث (ج)" class="w-full px-3 py-2 bg-slate-950/50 border border-slate-800 rounded-xl text-xs text-white">
                                    </div>
                                    <div>
                                        <input type="text" name="options[]" id="opt_3" placeholder="الخيار الرابع (د)" class="w-full px-3 py-2 bg-slate-950/50 border border-slate-800 rounded-xl text-xs text-white">
                                    </div>
                                </div>
                                
                                <div class="pt-2">
                                    <label for="correct_answer_mc" class="block text-[10px] font-semibold text-slate-400 mb-1">تحديد الإجابة الصحيحة من الخيارات أعلاه</label>
                                    <select name="correct_answer_mc" id="correct_answer_mc"
                                        class="w-full px-3 py-2 bg-slate-950/50 border border-slate-800 focus:border-primary-500 rounded-xl text-xs text-white focus:outline-none">
                                        <option value="0">الخيار الأول (أ)</option>
                                        <option value="1">الخيار الثاني (ب)</option>
                                        <option value="2">الخيار الثالث (ج)</option>
                                        <option value="3">الخيار الرابع (د)</option>
                                    </select>
                                </div>
                            </div>

                            <input type="hidden" name="correct_answer" id="correct_answer_hidden">

                            <button type="submit" onclick="prepareQuestionSubmit(event)" class="w-full py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-xs font-bold transition">
                                حفظ وإضافة السؤال
                            </button>
                        </form>
                    @endif
                @else
                    <div class="mb-6 p-4 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 text-xs">
                        تم تعطيل صلاحية إدارة وإعداد الاختبارات من قبل مدير النظام.
                    </div>
                @endif

                <!-- Questions List -->
                @if($course->quiz)
                    <div class="space-y-4">
                        <h4 class="text-xs font-bold text-slate-400 border-b border-slate-700/50 pb-2">أسئلة الاختبار الحالية</h4>
                        @forelse($course->quiz->questions as $question)
                            <div class="p-4 bg-slate-900/40 border border-slate-850 rounded-2xl space-y-3 hover:border-slate-755 transition">
                                <div class="flex items-start justify-between">
                                    <p class="text-xs font-bold text-white leading-relaxed">{{ $question->question_text }}</p>
                                    
                                    @if(auth()->user()->hasPermission('create_quizzes'))
                                        <form action="{{ route('trainer.questions.delete', $question->id) }}" method="POST" onsubmit="return confirm('هل تريد حذف هذا السؤال؟')">
                                            @csrf
                                            <button type="submit" class="p-1 text-rose-400 hover:bg-rose-500 hover:text-white rounded-lg transition shrink-0 ml-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>

                                @if($question->type === 'multiple_choice' && is_array($question->options))
                                    <div class="grid grid-cols-2 gap-2 text-[10px] text-slate-400">
                                        @foreach($question->options as $opt)
                                            <div class="p-2 bg-slate-950/40 rounded-lg border {{ $opt === $question->correct_answer ? 'border-emerald-500/30 text-emerald-400 font-bold bg-emerald-500/5' : 'border-slate-800/80' }}">
                                                {{ $opt }}
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="flex space-x-2 space-x-reverse text-[10px]">
                                        <span class="px-2.5 py-1 rounded-md border bg-slate-950/40 border-slate-800 text-slate-400">صح أو خطأ</span>
                                        <span class="px-2.5 py-1 rounded-md border bg-emerald-500/10 border-emerald-500/20 text-emerald-400 font-bold">الحل الصحيح: {{ $question->correct_answer }}</span>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="text-xs text-slate-500 text-center py-6">لم يتم إضافة أي أسئلة في هذا الاختبار بعد.</p>
                        @endforelse
                    </div>
                @else
                    <p class="text-xs text-amber-400 text-center py-6 bg-amber-500/5 border border-amber-500/10 rounded-2xl">الرجاء ضبط نسبة النجاح أعلاه لتهيئة وتفعيل الاختبار.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/tus-js-client@4.3.1/dist/tus.min.js"></script>
<script src="{{ asset('js/bunny-upload.js') }}" defer></script>
<script>
    function toggleVideoSource() {
        const type = document.getElementById('video_type').value;
        const urlContainer = document.getElementById('video-url-container');
        const fileContainer = document.getElementById('video-file-container');
        const urlInput = document.getElementById('video_url');
        const fileInput = document.getElementById('video_file');

        document.getElementById('video-file-label').textContent = type === 'bunny'
            ? 'اختر الفيديو — رفع مباشر مع استكمال عند انقطاع الاتصال'
            : 'اختر ملف الفيديو (الحد الأقصى 50MB للرفع المحلي)';
        if (type === 'file' || type === 'bunny') {
            urlContainer.classList.add('hidden');
            fileContainer.classList.remove('hidden');
            urlInput.required = false;
            fileInput.required = true;
        } else {
            urlContainer.classList.remove('hidden');
            fileContainer.classList.add('hidden');
            urlInput.required = true;
            fileInput.required = false;
        }
    }

    function toggleQuestionOptions() {
        const type = document.getElementById('question_type').value;
        const tfContainer = document.getElementById('correct-answer-tf-container');
        const mcContainer = document.getElementById('mc-options-container');

        const opt0 = document.getElementById('opt_0');
        const opt1 = document.getElementById('opt_1');
        const opt2 = document.getElementById('opt_2');
        const opt3 = document.getElementById('opt_3');

        if (type === 'true_false') {
            tfContainer.classList.remove('hidden');
            mcContainer.classList.add('hidden');
            opt0.required = false;
            opt1.required = false;
            opt2.required = false;
            opt3.required = false;
            opt0.disabled = true;
            opt1.disabled = true;
            opt2.disabled = true;
            opt3.disabled = true;
        } else {
            tfContainer.classList.add('hidden');
            mcContainer.classList.remove('hidden');
            opt0.required = true;
            opt1.required = true;
            opt2.required = true;
            opt3.required = true;
            opt0.disabled = false;
            opt1.disabled = false;
            opt2.disabled = false;
            opt3.disabled = false;
        }
    }

    function prepareQuestionSubmit(event) {
        const type = document.getElementById('question_type').value;
        const hiddenCorrect = document.getElementById('correct_answer_hidden');

        if (type === 'true_false') {
            hiddenCorrect.value = document.getElementById('correct_answer_tf').value;
        } else {
            // Get value of selected index
            const index = document.getElementById('correct_answer_mc').value;
            const inputVal = document.getElementById('opt_' + index).value.trim();
            if (!inputVal) {
                alert('يرجى كتابة نص الخيار المختار كإجابة صحيحة!');
                event.preventDefault();
                return;
            }
            hiddenCorrect.value = inputVal;
        }
    }

    // Run on startup
    document.addEventListener('DOMContentLoaded', () => {
        if(document.getElementById('video_type')) {
            toggleVideoSource();
        }
        if(document.getElementById('question_type')) {
            toggleQuestionOptions();
        }
    });
</script>
@endsection
