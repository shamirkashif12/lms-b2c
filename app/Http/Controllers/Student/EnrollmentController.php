<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\RedirectResponse;
use Spatie\Permission\Models\Role;

class EnrollmentController extends Controller
{
    public function store(Course $course): RedirectResponse
    {
        $user = auth()->user();

        if ($user->hasRole('super_admin') || $user->hasRole('manager')) {
            return back()->withErrors('Admin/Manager accounts cannot enroll as students.');
        }

        if (! $user->hasRole('student')) {
            Role::firstOrCreate(['name' => 'student']);
            $user->assignRole('student');
        }

        Enrollment::firstOrCreate([
            'user_id' => $user->id,
            'course_id' => $course->id,
        ], [
            'progress' => 0,
            'completed' => false,
        ]);

        return to_route('student.learn.course', $course)->with('success', 'Enrollment successful (demo checkout complete).');
    }
}
