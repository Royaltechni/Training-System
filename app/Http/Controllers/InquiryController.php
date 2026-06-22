<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseInquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'name' => 'nullable|string|max:255',
            'school_name' => 'nullable|string|max:255',
            'course_id' => 'nullable|exists:courses,id',
            'notes' => 'nullable|string|max:1000',
        ], [
            'email.required' => app()->getLocale() === 'ar' ? 'البريد الإلكتروني مطلوب.' : 'Email is required.',
            'email.email' => app()->getLocale() === 'ar' ? 'يجب إدخال بريد إلكتروني صحيح.' : 'Please provide a valid email.',
            'phone.required' => app()->getLocale() === 'ar' ? 'رقم الهاتف مطلوب.' : 'Phone number is required.',
        ]);

        $courseTitle = null;
        if ($request->course_id) {
            $course = Course::find($request->course_id);
            if ($course) {
                $courseTitle = $course->title;
            }
        }

        CourseInquiry::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'school_name' => $request->school_name,
            'course_id' => $request->course_id,
            'course_title' => $courseTitle,
            'status' => 'جديد',
            'notes' => $request->notes,
        ]);

        $successMsg = app()->getLocale() === 'ar'
            ? 'تم إرسال طلب الاشتراك بنجاح! سنتواصل معك قريباً.'
            : 'Your enrollment request has been submitted successfully! We will contact you soon.';

        return back()->with('success', $successMsg);
    }
}
