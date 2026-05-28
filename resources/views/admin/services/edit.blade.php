@extends('layouts.admin')
@section('title', 'Editar Servicio')

@section('content')
<div class="page-header">
    <h1><i class="fa-solid fa-pen" style="color:#a78bfa;margin-right:8px"></i>Editar Servicio</h1>
    <p>Modifica los datos del servicio "{{ $service->title }}".</p>
</div>

<form method="POST" action="{{ route('admin.services.update', $service) }}">
    @csrf
    @method('PUT')

    <div class="card">
        <div class="card-title"><i class="fa-solid fa-star"></i> Datos del Servicio</div>
        <div class="form-grid">

            <div class="form-group full">
                <label for="title">Título del servicio *</label>
                <input type="text" id="title" name="title"
                       value="{{ old('title', $service->title) }}"
                       placeholder="Ej: Diseño UI/UX" required />
            </div>

            <div class="form-group full">
                <label for="description">Descripción *</label>
                <textarea id="description" name="description" rows="4"
                          placeholder="Describe brevemente este servicio...">{{ old('description', $service->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="icon">Clase de icono Font Awesome</label>
                <input type="text" id="icon" name="icon"
                       value="{{ old('icon', $service->icon) }}"
                       placeholder="fa-solid fa-star" />
                <span class="form-hint">
                    Ejemplo: <code>fa-solid fa-pen-ruler</code>, <code>fa-solid fa-mobile-screen</code><br>
                    Consulta: <a href="https://fontawesome.com/icons" target="_blank" style="color:#a78bfa">fontawesome.com/icons</a>
                </span>
            </div>

            <div class="form-group">
                <label for="order">Orden de aparición</label>
                <input type="number" id="order" name="order"
                       value="{{ old('order', $service->order) }}"
                       min="0" max="99" />
                <span class="form-hint">Número menor = aparece primero.</span>
            </div>

            <div class="form-group full">
                <label>Estado</label>
                <label class="toggle-wrap">
                    <span class="toggle">
                        <input type="checkbox" name="is_active" value="1"
                               {{ old('is_active', $service->is_active) ? 'checked' : '' }}>
                        <span class="toggle-slider"></span>
                    </span>
                    <span class="toggle-label">Activo (visible en el portafolio)</span>
                </label>
            </div>

        </div>
    </div>

    <!-- Vista previa del ícono -->
    <div class="card" style="padding:20px 28px;">
        <div class="card-title"><i class="fa-regular fa-eye"></i> Vista previa del ícono</div>
        <div style="display:flex;align-items:center;gap:14px;">
            <span id="icon-preview" style="font-size:36px;color:#a78bfa;">
                <i class="{{ $service->icon }}"></i>
            </span>
            <span id="icon-label" style="color:#94a3b8;font-size:14px;">{{ $service->icon }}</span>
        </div>
    </div>

    <div class="btn-actions">
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk"></i> Guardar cambios
        </button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Cancelar
        </a>
        <form method="POST" action="{{ route('admin.services.destroy', $service) }}"
              style="margin:0;"
              onsubmit="return confirm('¿Eliminar el servicio «{{ $service->title }}»? Esta acción no se puede deshacer.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fa-solid fa-trash"></i> Eliminar servicio
            </button>
        </form>
    </div>
</form>

<script>
    const iconInput = document.getElementById('icon');
    const preview   = document.getElementById('icon-preview');
    const iconLabel = document.getElementById('icon-label');

    function updatePreview() {
        const cls = iconInput.value.trim();
        preview.innerHTML = `<i class="${cls}"></i>`;
        iconLabel.textContent = cls;
    }

    iconInput.addEventListener('input', updatePreview);
</script>
@endsection
