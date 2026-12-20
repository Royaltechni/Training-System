<?php

namespace App\Services;

use App\Models\Video;
use Illuminate\Support\Facades\Http;

class BunnyStream
{
    public function configured(): bool
    {
        return filled(config('bunny.library_id')) && filled(config('bunny.api_key')) && filled(config('bunny.token_key'));
    }

    public function request(string $method, string $path, array $data = []): array
    {
        abort_unless($this->configured(), 503, 'خدمة الفيديو غير مفعّلة بعد. تواصل مع مدير المنصة.');

        try {
            $response = Http::acceptJson()->withHeaders(['AccessKey' => config('bunny.api_key')])
                ->connectTimeout(10)->timeout(30)
                ->send($method, 'https://video.bunnycdn.com/library/'.config('bunny.library_id').'/videos'.$path, ['json' => $data]);
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            abort(502, 'تعذّر الاتصال بخدمة الفيديو. حاول مجددًا.');
        }

        abort_unless($response->successful(), 502, 'تعذّر تنفيذ الطلب لدى خدمة الفيديو. حاول مجددًا.');

        return $response->json() ?? [];
    }

    public function credentials(Video $video): array
    {
        abort_unless($this->configured(), 503);
        abort_unless((string) $video->bunny_library_id === (string) config('bunny.library_id'), 409);
        $expires = now()->addDay()->timestamp;

        return [
            'id' => $video->id,
            'videoId' => $video->bunny_video_id,
            'endpoint' => 'https://video.bunnycdn.com/tusupload',
            'headers' => [
                'AuthorizationSignature' => hash('sha256', $video->bunny_library_id.config('bunny.api_key').$expires.$video->bunny_video_id),
                'AuthorizationExpire' => (string) $expires,
                'LibraryId' => (string) $video->bunny_library_id,
                'VideoId' => $video->bunny_video_id,
            ],
        ];
    }

    public function embedUrl(Video $video): ?string
    {
        if (! $this->configured() || (string) $video->bunny_library_id !== (string) config('bunny.library_id')) {
            return null;
        }
        $expires = now()->addHours(6)->timestamp;
        $token = hash('sha256', config('bunny.token_key').$video->bunny_video_id.$expires);

        return 'https://player.mediadelivery.net/embed/'.$video->bunny_library_id.'/'.$video->bunny_video_id.'?'.http_build_query([
            'token' => $token, 'expires' => $expires, 'autoplay' => 'false',
        ]);
    }
}
