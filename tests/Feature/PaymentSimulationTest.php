<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymentSimulationTest extends TestCase
{
    use RefreshDatabase;

    private function startPayment(): array
    {
        Http::preventStrayRequests();
        $course = Course::create(['title' => 'Demo course', 'description' => 'Demo',
            'trainer_id' => User::factory()->create(['role' => 'trainer'])->id]);
        $user = User::factory()->create(['role' => 'teacher']);
        $this->actingAs($user)->post(route('teacher.payment-simulation.start', $course), ['amount_fils' => 1])->assertRedirect();
        $payment = DB::table('simulated_payments')->first();
        $this->assertSame(10000, $payment->amount_fils);

        return [$user, $course, $payment->reference];
    }

    public function test_success_enrolls_once_and_cannot_be_reversed_by_replay(): void
    {
        [$user, $course, $reference] = $this->startPayment();
        $this->get(route('teacher.payment-simulation.checkout', $reference))->assertOk()->assertSee('Demo course');
        $this->post(route('teacher.payment-simulation.complete', $reference), ['outcome' => 'succeeded'])->assertRedirect();
        $this->post(route('teacher.payment-simulation.complete', $reference), ['outcome' => 'succeeded'])->assertRedirect();
        $this->post(route('teacher.payment-simulation.complete', $reference), ['outcome' => 'failed'])->assertRedirect();
        $this->assertDatabaseCount('course_user', 1);
        $this->assertDatabaseHas('course_user', ['user_id' => $user->id, 'course_id' => $course->id]);
        $this->assertDatabaseHas('simulated_payments', ['reference' => $reference, 'status' => 'succeeded']);
        $this->get(route('teacher.payment-simulation.checkout', $reference))->assertOk()->assertSee('ابدأ الدورة');
        $this->get(route('teacher.course', $course))->assertOk();
        Http::assertNothingSent();
    }

    public function test_failed_payment_keeps_course_locked_and_new_attempt_can_succeed(): void
    {
        [$user, $course, $reference] = $this->startPayment();
        $this->post(route('teacher.payment-simulation.complete', $reference), ['outcome' => 'failed'])->assertRedirect();
        $this->assertDatabaseCount('course_user', 0);
        $this->get(route('teacher.course', $course))->assertForbidden();
        $this->get(route('teacher.payment-simulation.checkout', $reference))->assertOk()->assertSee('إعادة المحاولة');
        $this->post(route('teacher.payment-simulation.start', $course))->assertRedirect();
        $retry = DB::table('simulated_payments')->latest('id')->first();
        $this->post(route('teacher.payment-simulation.complete', $retry->reference), ['outcome' => 'succeeded'])->assertRedirect();
        $this->assertDatabaseHas('course_user', ['user_id' => $user->id, 'course_id' => $course->id]);
        $this->assertDatabaseHas('simulated_payments', ['reference' => $reference, 'status' => 'failed']);
    }

    public function test_other_users_roles_and_invalid_results_are_rejected(): void
    {
        [$user, $course, $reference] = $this->startPayment();
        $this->post(route('teacher.payment-simulation.complete', $reference), ['outcome' => 'anything'])->assertSessionHasErrors('outcome');
        $this->actingAs(User::factory()->create(['role' => 'teacher']));
        $this->get(route('teacher.payment-simulation.checkout', $reference))->assertNotFound();
        $this->post(route('teacher.payment-simulation.complete', $reference), ['outcome' => 'succeeded'])->assertNotFound();
        $this->actingAs(User::factory()->create(['role' => 'trainer']));
        $this->get(route('teacher.payment-simulation'))->assertForbidden();
        $this->assertDatabaseCount('course_user', 0);
    }

    public function test_simulation_is_unavailable_in_production(): void
    {
        [$user, $course, $reference] = $this->startPayment();
        $this->app->instance('env', 'production');
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $this->get(route('teacher.payment-simulation'))->assertNotFound();
        $this->post(route('teacher.payment-simulation.start', $course))->assertNotFound();
        $this->get(route('teacher.payment-simulation.checkout', $reference))->assertNotFound();
        $this->post(route('teacher.payment-simulation.complete', $reference), ['outcome' => 'succeeded'])->assertNotFound();
        $this->assertDatabaseCount('course_user', 0);
    }
}
