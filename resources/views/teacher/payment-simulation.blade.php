@extends('layouts.app')
@section('content')
<div dir="rtl" class="space-y-6">
    <h1 class="text-2xl font-bold">محاكاة الدفع والتسجيل</h1>
    <p class="rounded-xl bg-amber-100 text-amber-900 p-4">وضع تجريبي محلي — بدون Ziina أو خصم أموال. السعر الافتراضي لكل دورة 100 درهم للاختبار فقط. نجاح المحاكاة يضيف الدورة فعليًا لحسابك في قاعدة البيانات المحلية.</p>
    <a class="text-primary-600 underline" href="{{ route('teacher.dashboard') }}">دوراتي المسجل بها</a>
    <div class="grid gap-4 md:grid-cols-2">
    @forelse($courses as $course)
        <div class="rounded-xl border border-slate-300 p-5 space-y-3">
            <h2 class="font-bold">{{ $course->title }}</h2>
            <p>100.00 درهم — سعر تجريبي</p>
            @if(in_array($course->id, $assignedIds))
                <p class="text-emerald-600">التسجيل مفعّل</p>
                <a class="underline" href="{{ route('teacher.course', $course) }}">فتح الدورة</a>
            @else
                <form method="POST" action="{{ route('teacher.payment-simulation.start', $course) }}">
                    @csrf
                    <button class="rounded-lg bg-indigo-600 text-white px-5 py-3">تجربة الدفع والتسجيل</button>
                </form>
            @endif
        </div>
    @empty
        <p>لا توجد دورات حاليًا. أضف دورة من حساب المدرب أولًا.</p>
    @endforelse
    </div>
    <h2 class="text-xl font-bold">آخر محاولات المحاكاة</h2>
    @forelse($payments as $payment)
        <p><a class="underline" href="{{ route('teacher.payment-simulation.checkout', $payment->reference) }}">{{ $payment->reference }}</a> — {{ ['pending' => 'بانتظار النتيجة', 'succeeded' => 'نجاح تجريبي', 'failed' => 'فشل تجريبي'][$payment->status] }}</p>
    @empty
        <p>لم تبدأ أي محاولة بعد.</p>
    @endforelse
</div>
@endsection
