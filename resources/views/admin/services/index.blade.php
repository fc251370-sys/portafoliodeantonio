@extends('layouts.admin')
@section('title', 'Servicios')

@section('content')
<div class="page-header">
    <h1><i class="fa-solid fa-list-check" style="color:#a78bfa;margin-right:8px"></i>Servicios — ¿Qué hago?</h1>
    <p>Gestiona los servicios que aparecen en la sección "¿Qué hago?" del portafolio.</p>
</div>

<div style="display:flex; justify-content:flex-end; margin-bottom:20px;">
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Nuevo Servicio
    </a>
</div>

<div class="card">
    <div class="card-title"><i class="fa-solid fa-table-list"></i> Listado de Servicios</div>

    @if($services->isEmpty())
        <div style="text-align:center; padding:48px; color:#94a3b8;">
            <i class="fa-solid fa-inbox" style="font-size:40px; margin-bottom:12px; display:block;"></i>
            No hay servicios creados todavía.<br>
            <a href="{{ route('admin.services.create') }}" style="color:#a78bfa; text-decoration:underline; margin-top:8px; display:inline-block;">
                Crear primer servicio →
            </a>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Icono</th>
                        <th>Título</th>
                        <th>Descripción</th>
                        <th>Orden</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($services as $service)
                    <tr>
                        <td style="color:#94a3b8">{{ $service->id }}</td>
                        <td>
                            <span style="font-size:20px; color:#a78bfa;">
                                <i class="{{ $service->icon }}"></i>
                            </span>
                        </td>
                        <td style="font-weight:600;">{{ $service->title }}</td>
                        <td style="color:#94a3b8; max-width:280px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                            {{ $service->description }}
                        </td>
                        <td>{{ $service->order }}</td>
                        <td>
                            @if($service->is_active)
                                <span class="badge badge-green"><i class="fa-solid fa-circle" style="font-size:8px;"></i> Activo</span>
                            @else
                                <span class="badge badge-red"><i class="fa-solid fa-circle" style="font-size:8px;"></i> Inactivo</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex; gap:8px;">
                                <a href="{{ route('admin.services.edit', $service) }}"
                                   class="btn btn-secondary btn-sm">
                                    <i class="fa-solid fa-pen"></i> Editar
                                </a>
                                <form method="POST"
                                      action="{{ route('admin.services.destroy', $service) }}"
                                      onsubmit="return confirm('¿Eliminar el servicio «{{ $service->title }}»?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
