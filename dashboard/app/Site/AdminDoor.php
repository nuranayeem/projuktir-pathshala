<?php

namespace App\Site;

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Http\Request;

/* /ppi-admin: the page to sign in, or the own dashboard for who is signed in already */
class AdminDoor
{
    private const DASHBOARDS = [
        'admin' => 'admin.dashboard',
        'instructor' => 'instructor.dashboard',
        'student' => 'student.dashboard',
    ];

    public function __invoke(Request $request)
    {
        $dashboard = self::DASHBOARDS[$request->user()?->role] ?? null;

        return $dashboard
            ? redirect()->route($dashboard)
            : app()->call([app(LoginController::class), 'showLoginForm']);
    }
}
