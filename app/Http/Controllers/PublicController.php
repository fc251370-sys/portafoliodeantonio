<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Service;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Carga los datos comunes del portafolio (perfil + servicios activos)
     * y los pasa a la vista. Disponibles tanto en home.blade.php como en
     * el layout main.blade.php (sidebar lateral).
     */
    public function index()
    {
        $profile  = Profile::first();
        $services = Service::active()->get();

        return view('public.home', compact('profile', 'services'));
    }

    public function resume()
    {
        $profile  = Profile::first();
        $services = Service::active()->get();
        return view('public.resume', compact('profile', 'services'));
    }

    public function jobs()
    {
        $profile  = Profile::first();
        $services = Service::active()->get();
        return view('public.jobs', compact('profile', 'services'));
    }

    public function blog()
    {
        $profile  = Profile::first();
        $services = Service::active()->get();
        return view('public.blog', compact('profile', 'services'));
    }

    public function contact()
    {
        $profile  = Profile::first();
        $services = Service::active()->get();
        return view('public.contact', compact('profile', 'services'));
    }
}
