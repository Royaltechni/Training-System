<?php

namespace App\Console\Commands;

use App\Models\Video;
use App\Services\BunnyStream;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class MigrateLocalVideos extends Command
{
    protected $signature = 'bunny:migrate-local';

    protected $description = 'Copy existing local videos to Bunny Stream without deleting source files';

    public function handle(BunnyStream $bunny): int
    {
        if (! $bunny->configured()) {
            $this->error('Configure Bunny Stream credentials before migrating videos.');
            return self::FAILURE;
        }

        $failed = false;
        foreach (Video::whereNull('bunny_video_id')->lazyById() as $video) {
            $root = realpath(public_path('uploads/videos'));
            $path = str_starts_with($video->video_path, '/uploads/videos/')
                ? realpath(public_path($video->video_path)) : false;
            if (! $root || ! $path || ! str_starts_with($path, $root.DIRECTORY_SEPARATOR) || ! is_file($path)) {
                $this->warn("Video {$video->id}: source file unavailable; upload its original file to Bunny.");
                $failed = true;
                continue;
            }

            $remoteId = null;
            $stream = null;
            try {
                $remote = $bunny->request('POST', '', ['title' => $video->title]);
                if (! Str::isUuid($remote['guid'] ?? '')) {
                    throw new \RuntimeException('Invalid remote video ID.');
                }
                $remoteId = $remote['guid'];
                $stream = fopen($path, 'rb');
                if ($stream === false) {
                    throw new \RuntimeException('Cannot read video file.');
                }
                Http::withHeaders(['AccessKey' => config('bunny.api_key')])
                    ->connectTimeout(10)->timeout(3600)
                    ->withBody($stream, 'application/octet-stream')
                    ->put('https://video.bunnycdn.com/library/'.config('bunny.library_id').'/videos/'.$remoteId)
                    ->throw();
                $video->update([
                    'bunny_video_id' => $remoteId,
                    'bunny_library_id' => (string) config('bunny.library_id'),
                    'stream_status' => 'processing',
                ]);
                $this->info("Video {$video->id}: uploaded; awaiting processing. Source retained.");
            } catch (\Throwable $e) {
                $failed = true;
                if ($remoteId) {
                    try {
                        $bunny->request('DELETE', '/'.$remoteId);
                    } catch (\Throwable) {
                        $this->warn("Remote video {$remoteId} needs manual cleanup.");
                    }
                }
                $this->error("Video {$video->id}: migration failed; source retained. Retry the command.");
            } finally {
                if (is_resource($stream)) {
                    fclose($stream);
                }
            }
        }

        return $failed ? self::FAILURE : self::SUCCESS;
    }
}
