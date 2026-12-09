<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\App;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'appCount' => App::count(),
            'activeCount' => App::where('is_active', true)->count(),
            'inactiveCount' => App::where('is_active', false)->count(),
            'userCount' => User::count(),
            'recentApps' => App::orderByDesc('updated_at')->take(5)->get(),
        ]);
    }
}
