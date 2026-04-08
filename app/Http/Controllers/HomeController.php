<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'featuredCourses' => Course::with('category')->latest()->take(6)->get(),
            'categories' => Category::withCount('courses')->get(),
        ]);
    }
}
