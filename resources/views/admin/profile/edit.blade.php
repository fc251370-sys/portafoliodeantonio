@extends('layouts.admin')
@section('title', 'Editar Perfil')

@section('content')
<div class="page-header">
    <h1><i class="fa-regular fa-id-card" style="color:#a78bfa;margin-right:8px"></i>Editar Perfil</h1>
    <p>Esta información se mostrará en la sección "Sobre Mi" del portafolio.</p>
</div>

<form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <!-- ── DATOS PERSONALES ── -->
    <div class="card">
        <div class="card-title"><i class="fa-solid fa-user"></i> Datos Personales</div>
        <div class="form-grid">
            <div class="form-group">
                <label for="first_name">Nombre *</label>
                <input type="text" id="first_name" name="first_name"
                       value="{{ old('first_name', $profile->first_name ?? '') }}"
                       placeholder="Oscar" required />
            </div>
            <div class="form-group">
                <label for="last_name">Apellido *</label>
                <input type="text" id="last_name" name="last_name"
                       value="{{ old('last_name', $profile->last_name ?? '') }}"
                       placeholder="Romero" required />
            </div>
            <div class="form-group full">
                <label for="title">Título profesional *</label>
                <input type="text" id="title" name="title"
                       value="{{ old('title', $profile->title ?? '') }}"
                       placeholder="Software Developer" required />
            </div>
            <div class="form-group full">
                <label for="bio">Biografía / Texto "Sobre Mi"</label>
                <textarea id="bio" name="bio" rows="5"
                          placeholder="Escribe tu descripción personal...">{{ old('bio', $profile->bio ?? '') }}</textarea>
            </div>
        </div>
    </div>

    <!-- ── CONTACTO ── -->
    <div class="card">
        <div class="card-title"><i class="fa-solid fa-address-book"></i> Información de Contacto</div>
        <div class="form-grid">
            <div class="form-group">
                <label for="phone">Teléfono</label>
                <input type="tel" id="phone" name="phone"
                       value="{{ old('phone', $profile->phone ?? '') }}"
                       placeholder="+503 7262 7854" />
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                       value="{{ old('email', $profile->email ?? '') }}"
                       placeholder="example@mail.com" />
            </div>
            <div class="form-group">
                <label for="address">Dirección</label>
                <input type="text" id="address" name="address"
                       value="{{ old('address', $profile->address ?? '') }}"
                       placeholder="San Salvador, El Salvador" />
            </div>
            <div class="form-group">
                <label for="date_of_birth">Fecha de nacimiento</label>
                <input type="date" id="date_of_birth" name="date_of_birth"
                       value="{{ old('date_of_birth', $profile && $profile->date_of_birth ? $profile->date_of_birth->format('Y-m-d') : '') }}" />
            </div>
        </div>
    </div>

    <!-- ── FOTO DE PERFIL ── -->
    <div class="card">
        <div class="card-title"><i class="fa-regular fa-image"></i> Foto de Perfil</div>
        <div class="form-grid">
            <div class="form-group">
                <label for="photo">Subir nueva foto (JPG, PNG, WEBP — máx 2MB)</label>
                <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp" />
                <span class="form-hint">Si no subes foto nueva se mantendrá la actual.</span>
            </div>
            <div class="form-group" style="justify-content:center; align-items:flex-start;">
                @if($profile && $profile->photo_path)
                    <label>Foto actual</label>
                    <img src="{{ asset('storage/' . $profile->photo_path) }}"
                         alt="Foto de perfil"
                         style="width:100px;height:100px;object-fit:cover;border-radius:12px;border:2px solid #2e3147;margin-top:4px;" />
                    <label class="toggle-wrap" style="margin-top:10px;">
                        <span class="toggle">
                            <input type="checkbox" name="remove_photo" value="1">
                            <span class="toggle-slider"></span>
                        </span>
                        <span class="toggle-label" style="color:#fca5a5;font-size:13px;">Eliminar foto actual</span>
                    </label>
                @else
                    <label>Sin foto actual</label>
                    <div style="width:100px;height:100px;border-radius:12px;background:#232634;border:2px dashed #2e3147;display:flex;align-items:center;justify-content:center;color:#94a3b8;margin-top:4px;">
                        <i class="fa-regular fa-user" style="font-size:28px;"></i>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- ── CV PDF ── -->
    <div class="card">
        <div class="card-title"><i class="fa-regular fa-file-pdf"></i> Currículum Vitae (PDF)</div>
        <div class="form-grid">
            <div class="form-group">
                <label for="cv">Subir nuevo CV (PDF — máx 5MB)</label>
                <input type="file" id="cv" name="cv" accept="application/pdf" />
                <span class="form-hint">El botón "Descargar CV" del portafolio apuntará a este archivo.</span>
            </div>
            <div class="form-group" style="justify-content:center; align-items:flex-start;">
                @if($profile && $profile->cv_path)
                    <label>CV actual</label>
                    <a href="{{ asset('storage/' . $profile->cv_path) }}" target="_blank"
                       class="btn btn-secondary btn-sm" style="margin-top:6px;">
                        <i class="fa-regular fa-file-pdf"></i> Ver CV actual
                    </a>
                    <label class="toggle-wrap" style="margin-top:10px;">
                        <span class="toggle">
                            <input type="checkbox" name="remove_cv" value="1">
                            <span class="toggle-slider"></span>
                        </span>
                        <span class="toggle-label" style="color:#fca5a5;font-size:13px;">Eliminar CV actual</span>
                    </label>
                @else
                    <label style="margin-top:4px; color:#94a3b8; font-size:13px;">Sin CV subido</label>
                @endif
            </div>
        </div>
    </div>

    <!-- ── REDES SOCIALES ── -->
    <div class="card">
        <div class="card-title"><i class="fa-solid fa-share-nodes"></i> Redes Sociales</div>
        <div class="form-grid">
            <div class="form-group">
                <label for="facebook_url"><i class="fa-brands fa-facebook" style="color:#1773EA"></i> Facebook URL</label>
                <input type="url" id="facebook_url" name="facebook_url"
                       value="{{ old('facebook_url', $profile->facebook_url ?? '') }}"
                       placeholder="https://facebook.com/tu-perfil" />
            </div>
            <div class="form-group">
                <label for="twitter_url"><i class="fa-brands fa-twitter" style="color:#1C9CEA"></i> Twitter URL</label>
                <input type="url" id="twitter_url" name="twitter_url"
                       value="{{ old('twitter_url', $profile->twitter_url ?? '') }}"
                       placeholder="https://twitter.com/tu-usuario" />
            </div>
            <div class="form-group">
                <label for="linkedin_url"><i class="fa-brands fa-linkedin" style="color:#0072b1"></i> LinkedIn URL</label>
                <input type="url" id="linkedin_url" name="linkedin_url"
                       value="{{ old('linkedin_url', $profile->linkedin_url ?? '') }}"
                       placeholder="https://linkedin.com/in/tu-perfil" />
            </div>
            <div class="form-group">
                <label for="github_url"><i class="fa-brands fa-github"></i> GitHub URL</label>
                <input type="url" id="github_url" name="github_url"
                       value="{{ old('github_url', $profile->github_url ?? '') }}"
                       placeholder="https://github.com/tu-usuario" />
            </div>
            <div class="form-group">
                <label for="instagram_url"><i class="fa-brands fa-instagram" style="color:#e14a84"></i> Instagram URL</label>
                <input type="url" id="instagram_url" name="instagram_url"
                       value="{{ old('instagram_url', $profile->instagram_url ?? '') }}"
                       placeholder="https://instagram.com/tu-usuario" />
            </div>
            <div class="form-group">
                <label for="youtube_url"><i class="fa-brands fa-youtube" style="color:#FF0000"></i> YouTube URL</label>
                <input type="url" id="youtube_url" name="youtube_url"
                       value="{{ old('youtube_url', $profile->youtube_url ?? '') }}"
                       placeholder="https://youtube.com/@tu-canal" />
            </div>
        </div>
    </div>

    <!-- ── FOOTER ── -->
    <div class="card">
        <div class="card-title"><i class="fa-solid fa-copyright"></i> Texto del Footer</div>
        <div class="form-grid cols-1">
            <div class="form-group">
                <label for="footer_text">Texto que aparece al pie del portafolio</label>
                <input type="text" id="footer_text" name="footer_text"
                       value="{{ old('footer_text', $profile->footer_text ?? '') }}"
                       placeholder="© 2026 Todos los derechos reservados by Oscar Romero - Killua." />
            </div>
        </div>
    </div>

    <!-- ── BOTONES ── -->
    <div class="btn-actions">
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk"></i> Guardar cambios
        </button>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Cancelar
        </a>
    </div>
</form>
@endsection
