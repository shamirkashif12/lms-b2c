<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\RedirectResponse;

class CheckoutController extends Controller
{
    public function show(Course $course)
    {
        abort_unless(auth()->check(), 403);
        abort_unless(auth()->user()->hasRole('student'), 403, 'Only students can checkout.');

        return view('checkout.show', compact('course'));
    }

    public function success(Course $course): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user && $user->hasRole('student'), 403);

        Enrollment::firstOrCreate([
            'user_id' => $user->id,
            'course_id' => $course->id,
        ], [
            'progress' => 0,
            'completed' => false,
        ]);

        return to_route('student.learn.course', $course)->with('success', 'Payment successful. You are now enrolled in this course.');
    }
}
