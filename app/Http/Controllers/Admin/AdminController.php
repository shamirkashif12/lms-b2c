<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'managers' => User::role('manager')->count(),
            'students' => User::role('student')->count(),
            'courses' => Course::count(),
            'enrollments' => Enrollment::count(),
            'revenue' => Enrollment::query()->join('courses', 'courses.id', '=', 'enrollments.course_id')->sum('courses.price'),
        ]);
    }
}
