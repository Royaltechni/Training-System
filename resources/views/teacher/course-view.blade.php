@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-fadeIn">
    <!-- Header Back -->
    <div class="flex items-center space-x-3 space-x-reverse pb-4 border-b border-slate-800">
        <a href="{{ route('teacher.dashboard') }}" class="p-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </a>
        <div>
            <h2 class="text-xl font-bold text-white">{{ $course->title }}</h2>
            <p class="text-slate-400 text-xs mt-1">{{ __('المدرب') }}: <span class="text-primary-400 font-semibold">{{ $course->trainer->name ?? __('غير محدد') }}</span></p>
        </div>
    </div>

    <!-- Video Player & Sidebar grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Video Player and Tabs (Left/Main section) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Video Screen -->
            <div class="bg-slate-950 rounded-3xl overflow-hidden aspect-video border border-slate-800 shadow-2xl relative flex flex-col items-center justify-center">
                @if($currentVideo)
                    @php
                        $isYoutube = str_contains($currentVideo->video_path, 'youtube.com') || str_contains($currentVideo->video_path, 'youtu.be');
                        $embedUrl = '';
                        if ($isYoutube) {
                            // Extract video ID and construct embed url with enablejsapi=1
                            preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|win(?:dows)?|user/(?:[^/]+)/)?|youtu\.be/)([^"&?/ ]{11})%i', $currentVideo->video_path, $match);
                            if (isset($match[1])) {
                                $embedUrl = 'https://www.youtube.com/embed/' . $match[1] . '?enablejsapi=1&rel=0';
                            }
                        }
                    @endphp
                    
                    @if($currentVideo->bunny_video_id)
                        @if($bunnyEmbedUrl)
                            <iframe id="bunny-player" title="{{ $currentVideo->title }}" class="w-full h-full" src="{{ $bunnyEmbedUrl }}" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>
                        @else
                            <p class="text-slate-400 p-6">تشغيل الفيديو غير متاح حاليًا. تواصل مع مدير المنصة.</p>
                        @endif
                    @elseif($isYoutube && $embedUrl)
                        <iframe id="youtube-player" class="w-full h-full" src="{{ $embedUrl }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    @else
                        <!-- Native video player -->
                        <video id="video-player" class="w-full h-full object-cover" controls src="{{ $currentVideo->video_path }}"></video>
                    @endif
                @else
                    <div class="text-center p-6 text-slate-500">
                        <svg class="w-16 h-16 mx-auto mb-3 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        <p class="text-sm font-semibold">{{ __('لم يتم إضافة فيديوهات لهذه الدورة التدريبية بعد.') }}</p>
                    </div>
                @endif
            </div>

            <!-- Video Info & Course Tabs -->
            <div class="bg-slate-800/30 border border-slate-700/40 rounded-3xl p-6 shadow-xl space-y-4">
                <div class="border-b border-slate-750 pb-4">
                    <h3 class="text-base font-bold text-white">
                        @if($currentVideo)
                            {{ $currentVideo->title }}
                        @else
                            {{ __('تفاصيل الدورة') }}
                        @endif
                    </h3>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <h4 class="text-xs font-bold text-slate-400 mb-1">{{ __('وصف الكورس') }}:</h4>
                        <p class="text-xs text-slate-300 leading-relaxed">{{ $course->description }}</p>
                    </div>
                    @if($course->details)
                        <div>
                            <h4 class="text-xs font-bold text-slate-400 mb-1">{{ __('تفاصيل المحتوى (منهج الكورس)') }}:</h4>
                            <p class="text-xs text-slate-300 whitespace-pre-line leading-relaxed">{{ $course->details }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar List of Videos & Exam -->
        <div class="space-y-6">
            
            <!-- Progress Tracker -->
            <div class="bg-slate-800/50 border border-slate-700/50 rounded-3xl p-6 shadow-xl space-y-5">
                <h3 class="text-sm font-bold text-white">{{ __('مستوى الإنجاز والاختبار') }}</h3>
                
                <div class="space-y-1.5">
                    <div class="flex justify-between text-xs text-slate-400">
                        <span>{{ __('نسبة مشاهدة الفيديوهات:') }}</span>
                        <span class="font-bold text-primary-400">{{ $progress->progress_percent }}%</span>
                    </div>
                    <div class="w-full bg-slate-700 rounded-full h-1.5 overflow-hidden">
                        <div class="bg-gradient-to-l from-primary-500 to-indigo-400 h-1.5 rounded-full" style="width: {{ $progress->progress_percent }}%"></div>
                    </div>
                </div>

                <div class="pt-2">
                    @if($progress->passed)
                        <!-- If Passed, show certificate -->
                        <div class="p-4 bg-emerald-500/10 border border-emerald-500/20 rounded-2xl text-center space-y-3">
                            <p class="text-xs font-bold text-emerald-400">{{ __('تهانينا! لقد اجتزت اختبار هذه الدورة.') }}</p>
                            <a href="{{ route('teacher.certificate', $course->certificates->where('user_id', auth()->id())->first()->id ?? 0) }}" target="_blank"
                               class="w-full inline-flex items-center justify-center py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-xs font-bold transition">
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                {{ __('تنزيل/عرض الشهادة المعتمدة') }}
                            </a>
                        </div>
                    @else
                        <!-- Action for quiz -->
                        @if($progress->progress_percent >= 100)
                            @if($course->quiz)
                                <a href="{{ route('teacher.quiz', $course->id) }}"
                                   class="w-full block text-center py-3 bg-gradient-to-r from-primary-600 to-indigo-500 hover:from-primary-500 hover:to-indigo-400 text-white rounded-2xl font-bold text-xs shadow-lg shadow-primary-600/30 transition">
                                    {{ __('البدء في اختبار نهاية الكورس') }}
                                </a>
                            @else
                                <div class="p-3 bg-emerald-500/10 border border-emerald-500/20 rounded-xl text-center text-xs text-emerald-400 font-bold">
                                    {{ __('لقد أكملت مشاهدة جميع المحاضرات بنجاح.') }}
                                </div>
                            @endif
                        @else
                            <button disabled
                               class="w-full py-3 bg-slate-700 text-slate-500 rounded-2xl font-bold text-xs border border-slate-750 cursor-not-allowed">
                                {{ __('البدء في الاختبار (شاهد كافة المحاضرات أولاً)') }}
                            </button>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Videos Checklist -->
            <div class="bg-slate-800/30 border border-slate-700/40 rounded-3xl p-6 shadow-xl space-y-4">
                <h3 class="text-sm font-bold text-white border-b border-slate-750 pb-2">{{ __('قائمة محاضرات الدورة') }}</h3>
                
                <div class="space-y-2 max-h-[400px] overflow-y-auto pr-1">
                    @forelse($course->videos as $video)
                        @php
                            $isCompleted = in_array($video->id, $completedVideoIds);
                            $isActive = $currentVideo && $currentVideo->id === $video->id;
                        @endphp
                        
                        <div class="flex items-center justify-between p-3 rounded-2xl border transition duration-150 
                            {{ $isActive ? 'bg-primary-500/10 border-primary-500/30' : 'bg-slate-900/40 border-slate-850 hover:border-slate-700' }}">
                            
                            <!-- Video Link -->
                            <a href="{{ route('teacher.course', ['course' => $course->id, 'video' => $video->id]) }}" 
                               class="flex-1 flex items-center space-x-2 space-x-reverse overflow-hidden pl-2">
                                <span class="w-6 h-6 rounded-lg text-[10px] font-bold flex items-center justify-center shrink-0 
                                    {{ $isActive ? 'bg-primary-500 text-white' : 'bg-slate-800 text-slate-500 border border-slate-700' }}">
                                    {{ $video->sort_order }}
                                </span>
                                <span class="text-xs font-medium truncate {{ $isActive ? 'text-white font-bold' : 'text-slate-300' }}">
                                    {{ $video->title }}
                                </span>
                            </a>

                            <!-- Watched Indicator (Static, auto-completed) -->
                            <div class="shrink-0 flex items-center">
                                <div class="w-6 h-6 rounded-lg border flex items-center justify-center transition duration-150
                                    {{ $isCompleted ? 'bg-emerald-600 border-emerald-500 text-white' : 'border-slate-700 text-transparent' }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 text-center py-6">{{ __('لا توجد محاضرات في هذه الدورة.') }}</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>

@if($currentVideo && !in_array($currentVideo->id, $completedVideoIds))
@if($currentVideo->bunny_video_id)
<script src="https://cdn.embed.ly/player-0.1.0.min.js"></script>
@endif
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const watchedSeconds = new Set();
        let duration = {{ $currentVideo->duration_seconds }};
        let completedSent = false;
        const videoId = {{ $currentVideo->id }};
        
        console.log("Tracking watch progress for video ID: " + videoId + " with duration: " + duration + "s");

        function checkProgress(uniqueSeconds, videoDuration) {
            if (videoDuration <= 0) return;
            const percent = uniqueSeconds / videoDuration;
            
            // Check if 90% has been watched
            if (percent >= 0.90 && !completedSent) {
                completedSent = true;
                markVideoCompleted();
            }
        }

        function markVideoCompleted() {
            const url = "{{ route('teacher.video.complete', [$course->id, $currentVideo->id]) }}";
            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ completed: 1 })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert("{{ __('رائع! تمت مشاهدة المحاضرة بنجاح وتم تسجيل تقدمك تلقائياً.') }}");
                    window.location.reload();
                }
            })
            .catch(err => {
                console.error("Failed to mark completed:", err);
                completedSent = false;
            });
        }

        // HTML5 Player setup
        const bunnyIframe = document.getElementById('bunny-player');
        if (bunnyIframe && window.playerjs) {
            const bunnyPlayer = new playerjs.Player(bunnyIframe);
            bunnyPlayer.on('ready', () => {
                bunnyPlayer.on('timeupdate', (data) => {
                    const sec = Math.floor(data.seconds);
                    if (sec >= 0 && sec < data.duration) {
                        watchedSeconds.add(sec);
                        checkProgress(watchedSeconds.size, data.duration);
                    }
                });
            });
        }

        const video = document.getElementById('video-player');
        if (video) {
            video.addEventListener('timeupdate', () => {
                const sec = Math.floor(video.currentTime);
                if (sec >= 0 && sec < video.duration) {
                    watchedSeconds.add(sec);
                    checkProgress(watchedSeconds.size, video.duration);
                }
            });
        }

        // YouTube Player API setup
        const ytIframe = document.getElementById('youtube-player');
        if (ytIframe) {
            // Load YouTube script asynchronously
            var tag = document.createElement('script');
            tag.src = "https://www.youtube.com/iframe_api";
            var firstScriptTag = document.getElementsByTagName('script')[0];
            firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

            window.onYouTubeIframeAPIReady = function() {
                window.ytPlayer = new YT.Player('youtube-player', {
                    events: {
                        'onStateChange': onPlayerStateChange
                    }
                });
            }

            let ytInterval;
            function onPlayerStateChange(event) {
                if (event.data == YT.PlayerState.PLAYING) {
                    ytInterval = setInterval(() => {
                        if (window.ytPlayer && typeof window.ytPlayer.getCurrentTime === 'function') {
                            const currentTime = window.ytPlayer.getCurrentTime();
                            const ytDuration = window.ytPlayer.getDuration() || duration;
                            const sec = Math.floor(currentTime);
                            if (sec >= 0 && sec < ytDuration) {
                                watchedSeconds.add(sec);
                                checkProgress(watchedSeconds.size, ytDuration);
                            }
                        }
                    }, 1000);
                } else {
                    clearInterval(ytInterval);
                }
            }
        }
    });
</script>
@endif
@endsection
