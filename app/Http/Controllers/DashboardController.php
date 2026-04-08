<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class DashboardController extends Controller
{
    public function __invoke(): RedirectResponse
    {
        $user = auth()->user();

        if ($user->hasRole('super_admin')) {
            return to_route('admin.dashboard');
        }

        if ($user->hasRole('manager')) {
            return to_route('manager.dashboard');
        }

        return to_route('student.dashboard');
    }
}
