# 📊 ANÁLISIS - Panel Admin "Sobre Mi" (About)

**Fecha:** 28 de Mayo de 2026  
**Estado Actual:** Información Hardcodeada ❌  
**Objetivo:** Crear panel admin dinámico ✅

---

## 🔍 Situación Actual del Proyecto

### ✅ Lo que YA existe:

1. **Sistema de Autenticación Jetstream**
   - Login/Register funcionales
   - Panel de perfil de usuario en `/profile`
   - Foto de perfil
   - Formularios con Livewire

2. **Estructura de Vistas**
   - Layouts preparados
   - Vistas públicas (`public/home.blade.php`)
   - Vistas de perfil (`profile/`)

3. **Modelos Base**
   - Model User con atributos: name, email, password
   - Middleware de autenticación funcional

### ❌ Lo que NO existe (Falta implementar):

1. **Tabla de Perfiles Dinámicos**
   - NO hay tabla propia para datos del portafolio
   - La info está hardcodeada en vistas Blade

2. **Controlador de Administración**
   - NO hay controlador para editar info del portafolio
   - Solo existe PublicController (para ver, no editar)

3. **Modelos de Datos**
   - NO hay modelo Profile
   - NO hay tabla profiles en BD

4. **Rutas de Admin**
   - NO hay rutas protegidas para admin
   - Las rutas están en `public.php` (sin protección)

5. **Vistas de Admin**
   - NO hay interface para editar "Sobre mi"
   - NO hay dashboard administrativo

---

## 📋 Información "Sobre Mi" Actual (HARDCODEADA)

**Ubicación:** `resources/views/public/home.blade.php`

```blade
Nombre            : Ismael Catalá Gil
Puesto/Titulo     : Software Developer
Teléfono          : +123 456 7890
Email             : example@mail.com
Dirección         : Madrid, España
Año Nacimiento    : 24 Sept, 1987
Foto Perfil       : /images/LOGO.jpg
```

---

## 🎯 ¿QUÉ HAY QUE HACER?

### FASE 1: Base de Datos (1 tabla nueva)

Crear tabla `profiles` para almacenar información del portafolio:

```sql
CREATE TABLE profiles (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL UNIQUE,
    
    -- Información Personal
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    title VARCHAR(100),                 -- "Software Developer"
    bio TEXT,                           -- Biografía
    phone VARCHAR(20),
    address VARCHAR(255),
    date_of_birth DATE,
    
    -- Información Profesional
    years_experience INT,               -- Años de experiencia
    current_position VARCHAR(255),
    company VARCHAR(255),
    
    -- Archivos
    photo_path VARCHAR(255),            -- Foto de perfil
    cv_path VARCHAR(255),               -- CV/PDF
    
    -- Redes Sociales (URLs)
    facebook_url VARCHAR(255),
    twitter_url VARCHAR(255),
    linkedin_url VARCHAR(255),
    github_url VARCHAR(255),
    dribbble_url VARCHAR(255),
    instagram_url VARCHAR(255),
    
    -- Control de Datos
    is_published BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX (user_id)
);
```

---

### FASE 2: Modelo (1 archivo nuevo)

**Archivo:** `app/Models/Profile.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    protected $table = 'profiles';
    
    protected $fillable = [
        'user_id',
        'first_name', 'last_name',
        'title', 'bio', 'phone', 'address',
        'date_of_birth', 'years_experience',
        'current_position', 'company',
        'photo_path', 'cv_path',
        'facebook_url', 'twitter_url', 'linkedin_url',
        'github_url', 'dribbble_url', 'instagram_url',
        'is_published'
    ];
    
    protected $casts = [
        'date_of_birth' => 'date',
        'is_published' => 'boolean',
        'years_experience' => 'integer',
    ];
    
    // Relación con User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    // Accesores útiles
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }
    
    public function getAgeAttribute(): int
    {
        return $this->date_of_birth?->age ?? 0;
    }
}
```

---

### FASE 3: Migración (1 archivo)

**Archivo:** `database/migrations/2026_05_28_create_profiles_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            
            // Personal Info
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('title')->nullable();
            $table->text('bio')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('address')->nullable();
            $table->date('date_of_birth')->nullable();
            
            // Professional Info
            $table->integer('years_experience')->nullable();
            $table->string('current_position')->nullable();
            $table->string('company')->nullable();
            
            // Files
            $table->string('photo_path')->nullable();
            $table->string('cv_path')->nullable();
            
            // Social URLs
            $table->string('facebook_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('github_url')->nullable();
            $table->string('dribbble_url')->nullable();
            $table->string('instagram_url')->nullable();
            
            // Control
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('profiles');
    }
};
```

---

### FASE 4: Controlador de Admin (1 archivo)

**Archivo:** `app/Http/Controllers/Admin/ProfileController.php`

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // Middleware: Solo admin autenticado
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    // Vista formulario de edición
    public function edit()
    {
        $profile = auth()->user()->profile ?? new Profile();
        return view('admin.profile.edit', compact('profile'));
    }
    
    // Guardar cambios
    public function update(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'title' => 'required|string|max:100',
            'bio' => 'nullable|string|max:5000',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'years_experience' => 'nullable|integer|min:0',
            'current_position' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cv' => 'nullable|mimes:pdf|max:5120',
            'facebook_url' => 'nullable|url',
            'twitter_url' => 'nullable|url',
            'linkedin_url' => 'nullable|url',
            'github_url' => 'nullable|url',
            'dribbble_url' => 'nullable|url',
            'instagram_url' => 'nullable|url',
        ]);
        
        $profile = auth()->user()->profile ?? new Profile();
        $profile->user_id = auth()->id();
        
        // Procesar foto
        if ($request->hasFile('photo')) {
            if ($profile->photo_path) {
                Storage::delete($profile->photo_path);
            }
            $validated['photo_path'] = $request->file('photo')->store('profiles', 'public');
        }
        
        // Procesar CV
        if ($request->hasFile('cv')) {
            if ($profile->cv_path) {
                Storage::delete($profile->cv_path);
            }
            $validated['cv_path'] = $request->file('cv')->store('cvs', 'public');
        }
        
        $profile->fill($validated)->save();
        
        return redirect()->back()->with('success', 'Perfil actualizado correctamente');
    }
}
```

---

### FASE 5: Rutas de Admin (Modificar)

**Archivo:** `routes/public.php` → Crear `routes/admin.php`

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProfileController;

// Rutas protegidas (requieren autenticación)
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
    // Perfil - editar "Sobre Mi"
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    
});
```

Y modificar `routes/public.php` para usar la nueva tabla:

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;

// Rutas públicas (sin autenticación)
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/resume', [PublicController::class, 'resume'])->name('resume');
Route::get('/jobs', [PublicController::class, 'jobs'])->name('jobs');
Route::get('/blog', [PublicController::class, 'blog'])->name('blog');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');

// Cargar admin
require base_path('routes/admin.php');
```

---

### FASE 6: Actualizar Controlador Público

**Archivo:** `app/Http/Controllers/PublicController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Profile;

class PublicController extends Controller
{
    public function index()
    {
        // Obtener perfil de la BD (dinámico)
        $profile = Profile::where('is_published', true)->first();
        
        return view('public.home', compact('profile'));
    }
    
    // ... otros métodos
}
```

---

### FASE 7: Vistas de Admin (2 archivos nuevos)

**Archivo:** `resources/views/admin/dashboard.blade.php`

```blade
@extends('layouts.layoutMaster')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Panel de Administración</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <a href="{{ route('admin.profile.edit') }}" class="btn btn-primary">
                                <i class="fa fa-edit"></i> Editar Perfil (Sobre Mi)
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
```

**Archivo:** `resources/views/admin/profile/edit.blade.php`

```blade
@extends('layouts.layoutMaster')

@section('title', 'Editar Perfil')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Editar Información Personal (Sobre Mi)</h5>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif
                    
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Nombre -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Nombre</label>
                                <input type="text" name="first_name" class="form-control" 
                                    value="{{ old('first_name', $profile->first_name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Apellido</label>
                                <input type="text" name="last_name" class="form-control" 
                                    value="{{ old('last_name', $profile->last_name) }}" required>
                            </div>
                        </div>
                        
                        <!-- Título/Puesto -->
                        <div class="mb-3">
                            <label class="form-label">Título Profesional</label>
                            <input type="text" name="title" class="form-control" 
                                placeholder="ej: Software Developer" 
                                value="{{ old('title', $profile->title) }}" required>
                            <small class="form-text text-muted">Ej: Software Developer, Full Stack Engineer, etc</small>
                        </div>
                        
                        <!-- Biografía -->
                        <div class="mb-3">
                            <label class="form-label">Biografía</label>
                            <textarea name="bio" class="form-control" rows="4" 
                                placeholder="Cuéntanos sobre ti...">{{ old('bio', $profile->bio) }}</textarea>
                        </div>
                        
                        <!-- Contacto -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Teléfono</label>
                                <input type="text" name="phone" class="form-control" 
                                    value="{{ old('phone', $profile->phone) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Dirección</label>
                                <input type="text" name="address" class="form-control" 
                                    value="{{ old('address', $profile->address) }}">
                            </div>
                        </div>
                        
                        <!-- Información Profesional -->
                        <h6 class="mb-3">Información Profesional</h6>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Puesto Actual</label>
                                <input type="text" name="current_position" class="form-control" 
                                    value="{{ old('current_position', $profile->current_position) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Empresa</label>
                                <input type="text" name="company" class="form-control" 
                                    value="{{ old('company', $profile->company) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Años de Experiencia</label>
                                <input type="number" name="years_experience" class="form-control" 
                                    min="0" value="{{ old('years_experience', $profile->years_experience) }}">
                            </div>
                        </div>
                        
                        <!-- Redes Sociales -->
                        <h6 class="mb-3">Redes Sociales</h6>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Facebook URL</label>
                                <input type="url" name="facebook_url" class="form-control" 
                                    value="{{ old('facebook_url', $profile->facebook_url) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Twitter URL</label>
                                <input type="url" name="twitter_url" class="form-control" 
                                    value="{{ old('twitter_url', $profile->twitter_url) }}">
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">LinkedIn URL</label>
                                <input type="url" name="linkedin_url" class="form-control" 
                                    value="{{ old('linkedin_url', $profile->linkedin_url) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">GitHub URL</label>
                                <input type="url" name="github_url" class="form-control" 
                                    value="{{ old('github_url', $profile->github_url) }}">
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Dribbble URL</label>
                                <input type="url" name="dribbble_url" class="form-control" 
                                    value="{{ old('dribbble_url', $profile->dribbble_url) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Instagram URL</label>
                                <input type="url" name="instagram_url" class="form-control" 
                                    value="{{ old('instagram_url', $profile->instagram_url) }}">
                            </div>
                        </div>
                        
                        <!-- Archivos -->
                        <h6 class="mb-3">Archivos</h6>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Foto de Perfil</label>
                                <input type="file" name="photo" class="form-control" accept="image/*">
                                @if ($profile->photo_path)
                                    <small class="text-success">✓ Foto actual cargada</small>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">CV (PDF)</label>
                                <input type="file" name="cv" class="form-control" accept=".pdf">
                                @if ($profile->cv_path)
                                    <small class="text-success">✓ CV actual cargado</small>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Botones -->
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save"></i> Guardar Cambios
                            </button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
```

---

### FASE 8: Actualizar User Model

**Archivo:** `app/Models/User.php` (agregar relación)

```php
// Agregar esto al modelo User:

public function profile()
{
    return $this->hasOne(Profile::class);
}
```

---

## 📊 Resumen de Cambios

| Componente | Archivo | Tipo | Estado |
|-----------|---------|------|--------|
| **Migración** | `2026_05_28_create_profiles_table.php` | Nueva | ❌ No existe |
| **Modelo** | `app/Models/Profile.php` | Nuevo | ❌ No existe |
| **Controlador** | `app/Http/Controllers/Admin/ProfileController.php` | Nuevo | ❌ No existe |
| **Rutas** | `routes/admin.php` | Nueva | ❌ No existe |
| **Vistas Admin** | `resources/views/admin/` | 2 nuevas | ❌ No existen |
| **Usuario Model** | `app/Models/User.php` | Modificar | ✅ Existe |
| **PublicController** | `app/Http/Controllers/PublicController.php` | Modificar | ✅ Existe |

---

## 🚀 Pasos de Implementación (Orden)

1. ✅ **Crear Migración** - Tabla `profiles`
2. ✅ **Crear Modelo** - `Profile.php`
3. ✅ **Crear Controlador Admin** - `Admin/ProfileController.php`
4. ✅ **Crear Rutas** - `routes/admin.php`
5. ✅ **Crear Vistas** - Dashboard y formulario
6. ✅ **Actualizar Models** - Relaciones
7. ✅ **Actualizar PublicController** - Datos dinámicos
8. ✅ **Ejecutar Migrations** - `php artisan migrate`
9. ✅ **Testear flujo** - Crear perfil y ver en frontend

---

## 📈 Flujo de Datos con la Nueva Estructura

```
┌──────────────────────────────┐
│   USUARIO INICIA SESIÓN      │
│  http://localhost/login      │
└──────────────┬───────────────┘
               ↓
┌──────────────────────────────┐
│   ACCEDE A PANEL ADMIN       │
│  http://localhost/admin      │
└──────────────┬───────────────┘
               ↓
┌──────────────────────────────┐
│  EDITA PERFIL "SOBRE MI"     │
│  http://localhost/admin/     │
│        profile/edit          │
└──────────────┬───────────────┘
               ↓
      ┌────────┴────────┐
      ↓                 ↓
   UPLOADS          VALIDA
   Foto/CV          Datos
      └────────┬────────┘
               ↓
    ┌──────────────────────┐
    │  GUARDA EN BD        │
    │  Tabla: profiles     │
    │  user_id: 1          │
    │  first_name: Ismael  │
    │  last_name: Catalá   │
    │  ... (todo dinámico) │
    └──────────────┬───────┘
                   ↓
    ┌──────────────────────────┐
    │   USUARIO ACCEDE         │
    │   http://localhost/      │
    └──────────────┬───────────┘
                   ↓
    ┌──────────────────────────────┐
    │  CARGA PERFIL DE BD          │
    │  PublicController@index()    │
    │  Profile::first()            │
    └──────────────┬───────────────┘
                   ↓
    ┌──────────────────────────────┐
    │  RENDERIZA home.blade.php    │
    │  CON DATOS DINÁMICOS         │
    │  {{ $profile->first_name }}  │
    │  {{ $profile->title }}       │
    │  ... etc                     │
    └──────────────────────────────┘
```

---

## ✅ Tablas Recomendadas para el Backend Completo

Además de la tabla `profiles`, si quieres un portafolio completo dinámico, necesitarás:

### 1. **Tabla: skills** (Habilidades/Competencias)
```sql
CREATE TABLE skills (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    name VARCHAR(100) NOT NULL,           -- "PHP", "JavaScript", "React"
    category VARCHAR(50),                 -- "Backend", "Frontend", "DevOps"
    proficiency INT,                      -- 1-100 (nivel de dominio)
    icon VARCHAR(255),                    -- Icono Font Awesome
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX (user_id)
);
```

### 2. **Tabla: experiences** (Experiencia Laboral)
```sql
CREATE TABLE experiences (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    company_name VARCHAR(255) NOT NULL,
    position VARCHAR(255) NOT NULL,
    start_date DATE,
    end_date DATE NULL,                   -- NULL si aún trabaja
    is_current BOOLEAN DEFAULT FALSE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX (user_id)
);
```

### 3. **Tabla: projects** (Proyectos/Portafolio)
```sql
CREATE TABLE projects (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    image_path VARCHAR(255),
    demo_url VARCHAR(255),
    github_url VARCHAR(255),
    technologies VARCHAR(500),             -- JSON: ["PHP", "Laravel", "MySQL"]
    featured BOOLEAN DEFAULT FALSE,        -- Destacado en home
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX (user_id),
    INDEX (featured)
);
```

### 4. **Tabla: blog_posts** (Blog)
```sql
CREATE TABLE blog_posts (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content LONGTEXT,
    image_path VARCHAR(255),
    excerpt VARCHAR(500),
    category VARCHAR(100),
    published_at TIMESTAMP NULL,           -- NULL = borrador
    views_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX (user_id),
    INDEX (published_at)
);
```

### 5. **Tabla: contact_messages** (Formulario de Contacto)
```sql
CREATE TABLE contact_messages (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    replied_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (is_read),
    INDEX (created_at)
);
```

### 6. **Tabla: testimonials** (Testimonios/Reseñas)
```sql
CREATE TABLE testimonials (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    author_name VARCHAR(255) NOT NULL,
    author_role VARCHAR(255),              -- "CEO", "Project Manager", etc
    company VARCHAR(255),
    content TEXT,
    rating INT DEFAULT 5,                  -- 1-5 estrellas
    image_path VARCHAR(255),               -- Foto de quien testifica
    is_published BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX (user_id),
    INDEX (is_published)
);
```

---

## 📊 Diagrama de Relaciones Completo

```
┌─────────────────────────────┐
│         USUARIOS            │
│  (users)                    │
├─────────────────────────────┤
│ id (PK)                     │
│ name                        │
│ email (UNIQUE)              │
│ password                    │
│ created_at                  │
└──────────┬──────────────────┘
           │ 1:1
           ├─────────────────────────────┐
           │                             │
           ▼                             ▼
┌──────────────────────┐    ┌││──────────────────────┐
│     PERFILES         │    1    SKILLS             │
│    (profiles)        │    │    (skills) 1:N       │
├─────────────────────┤    │──────────────────────────┤
│ id, user_id (FK)    │    │ id, user_id (FK)      │
│ first_name, ...     │    │ name, category        │
│ title, bio, phone   │    │ proficiency           │
│ social URLs, ...    │    └──────────────────────┘
└────────┬────────────┘
         │ 1:N
         ├─────────────────────────────┐
         │                             │
         ▼                             ▼
┌──────────────────────┐  ┌──────────────────────┐
│   EXPERIENCIAS       │  │     PROYECTOS        │
│ (experiences)        │  │    (projects)        │
├─────────────────────┤  ├─────────────────────┤
│ id, user_id (FK)    │  │ id, user_id (FK)    │
│ company_name        │  │ title, description  │
│ position, dates     │  │ image_path, URLs    │
└──────────────────────┘  │ technologies        │
                          └──────────────────────┘
         │
         ├─────────────────────────────┐
         │                             │
         ▼                             ▼
┌──────────────────────┐  ┌──────────────────────┐
│   BLOG POSTS         │  │   TESTIMONIALS       │
│   (blog_posts)       │  │  (testimonials)      │
├─────────────────────┤  ├─────────────────────┤
│ id, user_id (FK)    │  │ id, user_id (FK)    │
│ title, slug, ...    │  │ author_name, ...    │
│ content, category   │  │ rating, image       │
│ published_at        │  │ is_published        │
└──────────────────────┘  └──────────────────────┘
```

---

## 🎯 Prioridades

### MÍNIMO (Solo para funcionar):
1. ✅ Tabla `profiles`
2. ✅ Modelo `Profile`
3. ✅ Controlador `Admin/ProfileController`
4. ✅ Rutas admin
5. ✅ Vistas de admin
6. ✅ Actualizar `PublicController`

### RECOMENDADO (Para portafolio profesional):
7. ⭐ Tabla `skills`
8. ⭐ Tabla `experiences`
9. ⭐ Tabla `projects`

### OPCIONAL (Funcionalidades avanzadas):
10. ⭕ Tabla `blog_posts`
11. ⭕ Tabla `testimonials`
12. ⭕ Tabla `contact_messages`

---

## 📝 Notas Importantes

1. **Seguridad:** El controlador `Admin/ProfileController` debe estar protegido con middleware `auth` ✅
2. **Almacenamiento:** Las fotos y CVs se guardaran en `storage/app/public/` ✅
3. **Validación:** Los datos se validan tanto en frontend como backend ✅
4. **Relaciones:** El modelo `User` debe tener una relación `hasOne(Profile)` ✅
5. **Datos públicos:** La vista pública obtiene datos dinámicos de la BD ✅

---

**Documento Final:** 28 de Mayo de 2026  
**Estado:** Listo para Implementación ✅
