<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentSimulationController extends Controller
{
    private function guardSimulation(): void
    {
        abort_unless(app()->environment(['local', 'testing']), 404);
    }

    public function index(Request $request)
    {
        $this->guardSimulation();

        return view('teacher.payment-simulation', [
            'courses' => Course::orderBy('title')->get(),
            'assignedIds' => $request->user()->assignedCourses()->pluck('courses.id')->all(),
            'payments' => DB::table('simulated_payments')->where('user_id', $request->user()->id)
                ->latest('id')->limit(20)->get(),
        ]);
    }

    public function start(Request $request, Course $course)
    {
        $this->guardSimulation();
        abort_if($request->user()->assignedCourses()->where('courses.id', $course->id)->exists(), 409);
        $reference = (string) Str::uuid();
        DB::table('simulated_payments')->insert([
            'reference' => $reference, 'user_id' => $request->user()->id,
            'course_id' => $course->id, 'amount_fils' => 10000,
            'status' => 'pending', 'created_at' => now(), 'updated_at' => now(),
        ]);

        return redirect()->route('teacher.payment-simulation.checkout', $reference);
    }

    public function checkout(Request $request, string $reference)
    {
        $this->guardSimulation();
        $payment = DB::table('simulated_payments')->where('reference', $reference)
            ->where('user_id', $request->user()->id)->first();
        abort_unless($payment, 404);

        return view('teacher.payment-checkout', ['payment' => $payment,
            'course' => Course::findOrFail($payment->course_id)]);
    }

    public function complete(Request $request, string $reference)
    {
        $this->guardSimulation();
        $data = $request->validate(['outcome' => 'required|in:succeeded,failed']);
        DB::transaction(function () use ($request, $reference, $data) {
            // Serialize enrollment changes for this user, including parallel attempts.
            $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
            $payment = DB::table('simulated_payments')->where('reference', $reference)
                ->where('user_id', $user->id)->lockForUpdate()->first();
            abort_unless($payment, 404);
            if ($payment->status !== 'pending') {
                return;
            }
            if ($data['outcome'] === 'succeeded') {
                $user->assignedCourses()->syncWithoutDetaching([$payment->course_id]);
            }
            DB::table('simulated_payments')->where('id', $payment->id)->update([
                'status' => $data['outcome'], 'updated_at' => now(),
            ]);
        });

        return redirect()->route('teacher.payment-simulation.checkout', $reference);
    }
}
