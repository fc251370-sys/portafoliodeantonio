<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        $profile       = Profile::where('user_id', auth()->id())->first();
        $servicesCount = Service::where('user_id', auth()->id())->count();
        $activeCount   = Service::where('user_id', auth()->id())->where('is_active', true)->count();

        return view('admin.dashboard', compact('profile', 'servicesCount', 'activeCount'));
    }
}
