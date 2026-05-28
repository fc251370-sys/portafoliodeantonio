@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <h1><i class="fa-solid fa-gauge-high" style="color:#a78bfa;margin-right:8px"></i>Dashboard</h1>
    <p>Bienvenido, {{ auth()->user()->name }}. Administra tu sección "Sobre Mi" desde aquí.</p>
</div>

<!-- STATS -->
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="fa-regular fa-id-card"></i></div>
        <div class="stat-label">Perfil</div>
        <div class="stat-value" style="font-size:18px; margin-top:8px;">
            @if($profile)
                <span style="color:#86efac">✓ Configurado</span>
            @else
                <span style="color:#fca5a5">✗ Sin datos</span>
            @endif
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fa-solid fa-list-check"></i></div>
        <div class="stat-label">Total Servicios</div>
        <div class="stat-value">{{ $servicesCount }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fa-solid fa-toggle-on"></i></div>
        <div class="stat-label">Servicios Activos</div>
        <div class="stat-value" style="color:#86efac">{{ $activeCount }}</div>
    </div>
</div>

<!-- QUICK ACTIONS -->
<div class="card">
    <div class="card-title">
        <i class="fa-solid fa-bolt"></i> Acciones rápidas
    </div>
    <div class="quick-grid">
        <a href="{{ route('admin.profile.edit') }}" class="quick-card">
            <i class="fa-regular fa-id-card"></i>
            <span>Editar Perfil</span>
            <small>Nombre, bio, foto, CV, redes sociales</small>
        </a>
        <a href="{{ route('admin.services.index') }}" class="quick-card">
            <i class="fa-solid fa-list-check"></i>
            <span>Administrar Servicios</span>
            <small>Crear, editar y ordenar servicios</small>
        </a>
        <a href="{{ route('admin.services.create') }}" class="quick-card">
            <i class="fa-solid fa-plus-circle"></i>
            <span>Nuevo Servicio</span>
            <small>Agregar un servicio a "¿Qué hago?"</small>
        </a>
        <a href="{{ route('home') }}" target="_blank" class="quick-card">
            <i class="fa-solid fa-arrow-up-right-from-square"></i>
            <span>Ver Sitio</span>
            <small>Abre el portafolio en nueva pestaña</small>
        </a>
    </div>
</div>

@if(!$profile)
<div class="alert alert-danger">
    <i class="fa-solid fa-triangle-exclamation"></i>
    <strong>Atención:</strong> No has configurado tu perfil todavía.
    <a href="{{ route('admin.profile.edit') }}" style="color:#fca5a5;margin-left:8px;text-decoration:underline">Ir a Editar Perfil →</a>
</div>
@endif
@endsection
