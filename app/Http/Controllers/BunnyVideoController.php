<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Video;
use App\Services\BunnyStream;
use Illuminate\Http\Request;

class BunnyVideoController extends Controller
{
    public function preview(Video $video, BunnyStream $bunny)
    {
        abort_unless($video->course->trainer_id === auth()->id(), 403);
        abort_unless($video->bunny_video_id, 404);

        if (! in_array($video->stream_status, ['ready', 'failed'], true)) {
            $this->status($video, $bunny);
        }

        $embedUrl = $video->stream_status === 'ready' ? $bunny->embedUrl($video) : null;

        return response()->view('trainer.video-preview', compact('video', 'embedUrl'))
            ->header('Cache-Control', 'no-store');
    }

    public function store(Request $request, Course $course, BunnyStream $bunny)
    {
        abort_unless($course->trainer_id === auth()->id(), 403);
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'video_type' => 'sometimes|in:bunny',
            'video_url' => 'prohibited',
            'video_file' => 'prohibited',
            'duration_seconds' => 'required|integer|min:1',
            'sort_order' => 'nullable|integer|min:1',
            'resume_id' => 'nullable|integer',
        ]);

        if (! empty($data['resume_id'])) {
            $video = $course->videos()->whereNotNull('bunny_video_id')->findOrFail($data['resume_id']);
            abort_unless($video->stream_status === 'uploading', 409, 'هذا الفيديو تم رفعه بالفعل.');
        } else {
            $remote = $bunny->request('POST', '', ['title' => $data['title']]);
            abort_unless(isset($remote['guid']) && \Illuminate\Support\Str::isUuid($remote['guid']), 502);
            try {
                $video = $course->videos()->create([
                    'title' => $data['title'],
                    'duration_seconds' => $data['duration_seconds'],
                    'sort_order' => $data['sort_order'] ?? ($course->videos()->max('sort_order') + 1),
                    'video_path' => '',
                    'bunny_video_id' => $remote['guid'],
                    'bunny_library_id' => (string) config('bunny.library_id'),
                    'stream_status' => 'uploading',
                ]);
            } catch (\Throwable $e) {
                $bunny->request('DELETE', '/'.$remote['guid']);
                throw $e;
            }
        }

        return response()->json($bunny->credentials($video))->header('Cache-Control', 'no-store');
    }

    public function status(Video $video, BunnyStream $bunny)
    {
        abort_unless($video->course->trainer_id === auth()->id(), 403);
        abort_unless($video->bunny_video_id, 404);
        abort_unless((string) $video->bunny_library_id === (string) config('bunny.library_id'), 409);
        $remote = $bunny->request('GET', '/'.$video->bunny_video_id);
        $status = (int) ($remote['status'] ?? -1);
        $state = match ($status) {
            4 => 'ready',
            5, 6 => 'failed',
            0 => 'uploading',
            default => 'processing',
        };
        $video->stream_status = $state;
        if ($state === 'ready' && ($remote['length'] ?? 0) > 0) {
            $video->duration_seconds = (int) ceil($remote['length']);
        }
        $video->save();

        return response()->json(['status' => $state])->header('Cache-Control', 'no-store');
    }
}
