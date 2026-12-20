<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use App\Models\Video;
use App\Services\BunnyStream;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BunnyStreamTest extends TestCase
{
    use RefreshDatabase;

    private string $guid = '32d140e2-e4f4-4eec-9d53-20371e9be607';

    protected function setUp(): void
    {
        parent::setUp();
        config(['bunny.library_id' => '123', 'bunny.api_key' => 'private-api', 'bunny.token_key' => 'private-token']);
        Http::preventStrayRequests();
    }

    private function course(): Course
    {
        $trainer = User::factory()->create(['role' => 'trainer']);
        $this->actingAs($trainer);

        return Course::create(['title' => 'Course', 'description' => 'Test', 'trainer_id' => $trainer->id]);
    }

    private function video(Course $course): Video
    {
        return $course->videos()->create(['title' => 'Lesson', 'video_path' => '', 'duration_seconds' => 60,
            'bunny_video_id' => $this->guid, 'bunny_library_id' => '123', 'stream_status' => 'uploading']);
    }

    public function test_upload_credentials_are_signed_and_secrets_are_not_exposed(): void
    {
        $course = $this->course();
        Http::fake(['video.bunnycdn.com/*' => Http::response(['guid' => $this->guid])]);
        $response = $this->postJson(route('trainer.bunny.store', $course), ['title' => 'Lesson', 'duration_seconds' => 60])->assertOk();
        $headers = $response->json('headers');
        $this->assertSame(hash('sha256', '123private-api'.$headers['AuthorizationExpire'].$this->guid), $headers['AuthorizationSignature']);
        $response->assertDontSee('private-api')->assertDontSee('private-token');
        $this->assertDatabaseHas('videos', ['bunny_video_id' => $this->guid, 'stream_status' => 'uploading']);
        Http::assertSent(fn ($request) => $request->hasHeader('AccessKey', 'private-api') && $request['title'] === 'Lesson');
    }

    public function test_other_trainers_cannot_create_resume_or_check_uploads(): void
    {
        $course = $this->course();
        $video = $this->video($course);
        $this->actingAs(User::factory()->create(['role' => 'trainer']));
        $this->postJson(route('trainer.bunny.store', $course), ['title' => 'Lesson', 'duration_seconds' => 60])->assertForbidden();
        $this->getJson(route('trainer.bunny.status', $video))->assertForbidden();
        Http::assertNothingSent();
    }

    public function test_normal_upload_route_uses_bunny_and_rejects_local_or_external_sources(): void
    {
        $course = $this->course();
        foreach (['file', 'url'] as $type) {
            $this->postJson(route('trainer.videos.store', $course), [
                'title' => 'Lesson', 'duration_seconds' => 60, 'video_type' => $type,
            ])->assertUnprocessable();
        }
        Http::assertNothingSent();
        $this->assertDatabaseCount('videos', 0);
        Http::fake(['video.bunnycdn.com/*' => Http::response(['guid' => $this->guid])]);
        $this->postJson(route('trainer.videos.store', $course), [
            'title' => 'Lesson', 'duration_seconds' => 60,
        ])->assertOk()->assertJsonPath('videoId', $this->guid);
        $this->assertDatabaseHas('videos', ['video_path' => '', 'bunny_video_id' => $this->guid]);
    }

    public function test_local_migration_preserves_lesson_and_source_and_is_repeatable(): void
    {
        $course = $this->course();
        $directory = public_path('uploads/videos');
        if (! is_dir($directory)) mkdir($directory, 0755, true);
        $path = $directory.'/migration-test-'.uniqid().'.mp4';
        file_put_contents($path, 'video bytes');
        try {
            $video = $course->videos()->create([
                'title' => 'Legacy', 'video_path' => '/uploads/videos/'.basename($path),
                'duration_seconds' => 60,
            ]);
            Http::fake(['video.bunnycdn.com/*' => Http::sequence()
                ->push(['guid' => $this->guid])->push(['success' => true])]);
            $this->artisan('bunny:migrate-local')->assertSuccessful();
            $this->assertSame($this->guid, $video->fresh()->bunny_video_id);
            $this->assertSame('processing', $video->fresh()->stream_status);
            $this->assertFileExists($path);
            $this->artisan('bunny:migrate-local')->assertSuccessful();
            Http::assertSentCount(2);
        } finally {
            unlink($path);
        }
    }

    public function test_resume_reuses_the_same_video_without_creating_another_remote_video(): void
    {
        $course = $this->course();
        $video = $this->video($course);
        $this->postJson(route('trainer.bunny.store', $course), ['title' => 'Lesson', 'duration_seconds' => 60, 'resume_id' => $video->id])
            ->assertOk()->assertJsonPath('videoId', $this->guid);
        Http::assertNothingSent();
        $this->assertDatabaseCount('videos', 1);
    }

    public function test_provider_status_controls_visibility_and_duration(): void
    {
        $course = $this->course();
        $video = $this->video($course);
        Http::fake(['video.bunnycdn.com/*' => Http::sequence()->push(['status' => 3])->push(['status' => 4, 'length' => 123.4])]);
        $this->getJson(route('trainer.bunny.status', $video))->assertOk()->assertJsonPath('status', 'processing');
        $this->getJson(route('trainer.bunny.status', $video))->assertOk()->assertJsonPath('status', 'ready');
        $this->assertDatabaseHas('videos', ['id' => $video->id, 'duration_seconds' => 124, 'stream_status' => 'ready']);
    }

    public function test_missing_configuration_and_remote_failure_do_not_create_lessons(): void
    {
        $course = $this->course();
        config(['bunny.api_key' => null]);
        $this->postJson(route('trainer.bunny.store', $course), ['title' => 'Lesson', 'duration_seconds' => 60])->assertStatus(503);
        config(['bunny.api_key' => 'private-api']);
        Http::fake(['video.bunnycdn.com/*' => Http::response([], 500)]);
        $this->postJson(route('trainer.bunny.store', $course), ['title' => 'Lesson', 'duration_seconds' => 60])->assertStatus(502);
        $this->assertDatabaseCount('videos', 0);
    }

    public function test_embed_is_signed_and_only_assigned_teachers_can_access_it(): void
    {
        $course = $this->course();
        $video = $this->video($course);
        $video->update(['stream_status' => 'ready']);
        $teacher = User::factory()->create(['role' => 'teacher']);
        $this->actingAs($teacher)->get(route('teacher.course', $course))->assertForbidden();
        $teacher->assignedCourses()->attach($course);
        $teacher->unsetRelation('assignedCourses');
        $this->get(route('teacher.course', $course))->assertOk()->assertSee('bunny-player')->assertDontSee('private-token');
        $url = app(BunnyStream::class)->embedUrl($video);
        parse_str(parse_url($url, PHP_URL_QUERY), $query);
        $this->assertSame(hash('sha256', 'private-token'.$this->guid.$query['expires']), $query['token']);
        $video->update(['stream_status' => 'processing']);
        $this->get(route('teacher.course', ['course' => $course, 'video' => $video->id]))->assertNotFound();
    }

    public function test_remote_delete_failure_preserves_the_local_record(): void
    {
        $course = $this->course();
        $video = $this->video($course);
        Http::fake(['video.bunnycdn.com/*' => Http::response([], 500)]);
        $this->postJson(route('trainer.videos.delete', $video))->assertStatus(502);
        $this->assertDatabaseHas('videos', ['id' => $video->id]);
    }

    public function test_trainer_can_open_ready_video_from_course_list(): void
    {
        $course = $this->course();
        $video = $this->video($course);
        $video->update(['title' => 'test', 'stream_status' => 'ready']);
        $this->get(route('trainer.courses.edit', $course))->assertOk()
            ->assertSee(route('trainer.videos.preview', $video));
        $this->get(route('trainer.videos.preview', $video))->assertOk()
            ->assertSee('test')->assertSee('bunny-player')->assertSee('player.mediadelivery.net')
            ->assertDontSee('private-token')->assertHeader('Cache-Control', 'no-store, private');
        Http::assertNothingSent();
    }

    public function test_preview_reconciles_processing_and_does_not_play_unfinished_upload(): void
    {
        $video = $this->video($this->course());
        Http::fake(['video.bunnycdn.com/*' => Http::sequence()
            ->push(['status' => 3])->push(['status' => 4, 'length' => 60])]);
        $this->get(route('trainer.videos.preview', $video))->assertOk()
            ->assertSee('جارٍ تجهيز الفيديو')->assertDontSee('id="bunny-player"', false);
        $this->get(route('trainer.videos.preview', $video))->assertOk()->assertSee('bunny-player');
    }

    public function test_another_trainer_cannot_preview_video_or_query_provider(): void
    {
        $video = $this->video($this->course());
        $this->actingAs(User::factory()->create(['role' => 'trainer']));
        $this->get(route('trainer.videos.preview', $video))->assertForbidden();
        Http::assertNothingSent();
    }
}
