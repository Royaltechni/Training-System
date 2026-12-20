@extends('layouts.app')
@section('content')
<div dir="rtl" class="max-w-2xl mx-auto space-y-6 border rounded-2xl p-6">
    <h1 class="text-2xl font-bold">الدفع التجريبي</h1>
    <p class="bg-amber-100 text-amber-900 rounded-xl p-4">هذه محاكاة داخل النظام. لا تدخل بيانات بطاقة؛ لن يتم خصم أموال.</p>
    <h2 class="font-bold">{{ $course->title }}</h2>
    <p>{{ number_format($payment->amount_fils / 100, 2) }} درهم — مبلغ تجريبي</p>
    <p class="break-all">مرجع التجربة: {{ $payment->reference }}</p>
    @if($payment->status === 'pending')
        <p>اختار النتيجة التي تريد تجربتها:</p>
        <form method="POST" action="{{ route('teacher.payment-simulation.complete', $payment->reference) }}" class="flex flex-wrap gap-4">
            @csrf
            <button name="outcome" value="succeeded" class="bg-emerald-700 text-white px-5 py-3 rounded-xl">محاكاة نجاح الدفع وتفعيل التسجيل</button>
            <button name="outcome" value="failed" class="bg-red-700 text-white px-5 py-3 rounded-xl">محاكاة فشل الدفع</button>
        </form>
    @elseif($payment->status === 'succeeded')
        <p class="text-emerald-600 font-bold">نجحت محاكاة الدفع وتم تفعيل تسجيلك بالدورة.</p>
        <a class="underline" href="{{ route('teacher.course', $course) }}">ابدأ الدورة</a>
    @else
        <p class="text-red-600 font-bold">فشلت محاكاة الدفع. هذه المحاولة لم تفعّل التسجيل ولم تخصم أموالًا.</p>
        <form method="POST" action="{{ route('teacher.payment-simulation.start', $course) }}">
            @csrf
            <button class="bg-indigo-600 text-white px-5 py-3 rounded-xl">إعادة المحاولة</button>
        </form>
    @endif
    <a class="block underline" href="{{ route('teacher.payment-simulation') }}">العودة إلى دورات المحاكاة</a>
</div>
@endsection
