<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Lista todos los servicios del usuario autenticado.
     */
    public function index()
    {
        $services = Service::where('user_id', auth()->id())
            ->orderBy('order')
            ->get();

        return view('admin.services.index', compact('services'));
    }

    /**
     * Formulario para crear un nuevo servicio.
     */
    public function create()
    {
        return view('admin.services.create');
    }

    /**
     * Guarda un nuevo servicio en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:150',
            'description' => 'required|string|max:1000',
            'icon'        => 'nullable|string|max:100',
            'order'       => 'nullable|integer|min:0',
            'is_active'   => 'nullable|boolean',
        ]);

        Service::create([
            'user_id'     => auth()->id(),
            'title'       => $request->title,
            'description' => $request->description,
            'icon'        => $request->icon ?? 'fa-solid fa-star',
            'order'       => $request->order ?? 0,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', 'Servicio creado correctamente.');
    }

    /**
     * Formulario para editar un servicio existente.
     */
    public function edit(Service $service)
    {
        $this->authorizeService($service);
        return view('admin.services.edit', compact('service'));
    }

    /**
     * Actualiza un servicio existente.
     */
    public function update(Request $request, Service $service)
    {
        $this->authorizeService($service);

        $request->validate([
            'title'       => 'required|string|max:150',
            'description' => 'required|string|max:1000',
            'icon'        => 'nullable|string|max:100',
            'order'       => 'nullable|integer|min:0',
            'is_active'   => 'nullable|boolean',
        ]);

        $service->update([
            'title'       => $request->title,
            'description' => $request->description,
            'icon'        => $request->icon ?? 'fa-solid fa-star',
            'order'       => $request->order ?? 0,
            'is_active'   => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', 'Servicio actualizado correctamente.');
    }

    /**
     * Elimina un servicio.
     */
    public function destroy(Service $service)
    {
        $this->authorizeService($service);
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Servicio eliminado correctamente.');
    }

    /**
     * Verifica que el servicio pertenezca al usuario autenticado.
     */
    private function authorizeService(Service $service): void
    {
        if ($service->user_id !== auth()->id()) {
            abort(403, 'No tienes permiso para acceder a este servicio.');
        }
    }
}
