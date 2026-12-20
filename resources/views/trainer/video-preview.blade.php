@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <a href="{{ route('trainer.courses.edit', $video->course_id) }}" class="text-sm text-primary-400 hover:underline">الرجوع إلى فيديوهات الكورس</a>
    <h2 class="text-xl font-bold">{{ $video->title }}</h2>
    @if($embedUrl)
        <div class="relative w-full bg-black rounded-2xl overflow-hidden" style="aspect-ratio: 16 / 9">
            <iframe id="bunny-player" title="{{ $video->title }}" src="{{ $embedUrl }}" class="absolute inset-0 w-full h-full border-0" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>
        </div>
    @elseif($video->stream_status === 'failed')
        <p role="status">فشل تجهيز الفيديو. ارجع إلى الكورس وأعد رفعه.</p>
    @elseif($video->stream_status !== 'ready')
        <p role="status">{{ $video->stream_status === 'uploading' ? 'لم يكتمل رفع الفيديو بعد.' : 'جارٍ تجهيز الفيديو للمشاهدة.' }}</p>
        <a href="{{ route('trainer.videos.preview', $video) }}" class="text-sm text-primary-400 hover:underline">تحديث حالة الفيديو</a>
    @else
        <p role="status">تعذّر تحميل مشغّل الفيديو. راجع إعدادات خدمة الفيديو.</p>
    @endif
</div>
@endsection
