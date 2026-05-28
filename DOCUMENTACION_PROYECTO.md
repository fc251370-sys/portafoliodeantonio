# 📋 Documentación Completa - Proyecto Portafolio Laravel

**Versión:** 1.0  
**Fecha:** 28 de Mayo de 2026  
**Tecnología:** Laravel 9.x + Jetstream + Livewire  
**Base de Datos:** MySQL

---

## 📑 Tabla de Contenidos

1. [Descripción General](#descripción-general)
2. [Estructura del Proyecto](#estructura-del-proyecto)
3. [Tecnologías Utilizadas](#tecnologías-utilizadas)
4. [Configuración y Ambiente](#configuración-y-ambiente)
5. [Base de Datos](#base-de-datos)
6. [Componentes Backend](#componentes-backend)
7. [Componentes Frontend](#componentes-frontend)
8. [Rutas y Navegación](#rutas-y-navegación)
9. [Autenticación y Seguridad](#autenticación-y-seguridad)
10. [Guía de Edición de Datos](#guía-de-edición-de-datos)

---

## 🎯 Descripción General

Este es un **Proyecto de Portafolio Personal** desarrollado en **Laravel 9** con **Jetstream** como sistema de autenticación y gestión de equipos.

### Objetivos del Proyecto:
- Crear un portafolio web profesional
- Mostrar información personal y profesional
- Presentar experiencia laboral (Jobs)
- Mostrar un blog
- Sistema de contacto
- Autenticación segura de usuarios
- Panel de administración integrado

### Estado Actual:
- ✅ Frontend estático con información hardcodeada
- ✅ Autenticación con Jetstream
- ✅ Estructura base lista
- ⚠️ Backend parcialmente implementado
- ⚠️ Base de datos con tablas mínimas

---

## 📁 Estructura del Proyecto

```
portafolio-practica/
│
├── 📁 app/                          # Código de aplicación
│   ├── Actions/                     # Acciones de Fortify/Jetstream
│   │   ├── Fortify/                 # Acciones de autenticación
│   │   └── Jetstream/               # Acciones de equipos
│   ├── Console/                     # Comandos de consola
│   │   └── Kernel.php               # Registro de comandos
│   ├── Exceptions/                  # Gestión de excepciones
│   │   └── Handler.php              # Manejador de errores
│   ├── Helpers/                     # Funciones auxiliares
│   │   └── Helpers.php              # Funciones globales
│   ├── Http/
│   │   ├── Controllers/             # Controladores
│   │   │   ├── Controller.php       # Clase base
│   │   │   └── PublicController.php # Controlador principal
│   │   ├── Kernel.php               # Registro de middleware
│   │   └── Middleware/              # Middlewares personalizados
│   ├── Models/                      # Modelos Eloquent
│   │   └── User.php                 # Modelo de usuario
│   └── Providers/                   # Service Providers
│       ├── AppServiceProvider.php
│       ├── AuthServiceProvider.php
│       ├── RouteServiceProvider.php
│       └── [Otros Providers]
│
├── 📁 bootstrap/                    # Archivos de inicialización
│   └── app.php                      # Instancia de la aplicación
│
├── 📁 config/                       # Configuración de la aplicación
│   ├── app.php                      # Configuración general
│   ├── database.php                 # Conexions de BD
│   ├── auth.php                     # Configuración de autenticación
│   ├── mail.php                     # Configuración de correo
│   ├── custom.php                   # Configuración personalizada
│   └── [Otros archivos config]
│
├── 📁 database/                     # Archivos de base de datos
│   ├── migrations/                  # Migraciones (esquema)
│   │   ├── 2014_10_12_000000_create_users_table.php
│   │   ├── 2014_10_12_100000_create_password_resets_table.php
│   │   ├── 2014_10_12_200000_add_two_factor_columns_to_users_table.php
│   │   ├── 2019_08_19_000000_create_failed_jobs_table.php
│   │   ├── 2019_12_14_000001_create_personal_access_tokens_table.php
│   │   └── 2023_03_08_111702_create_sessions_table.php
│   ├── factories/                   # Factorías de datos
│   │   └── UserFactory.php
│   └── seeders/                     # Semillas de datos
│       └── DatabaseSeeder.php
│
├── 📁 resources/                    # Recursos del frontend
│   ├── assets/                      # Archivos compilados
│   │   ├── js/
│   │   ├── css/
│   │   └── images/
│   ├── views/                       # Vistas Blade
│   │   ├── layouts/                 # Layouts base
│   │   │   ├── main.blade.php       # Layout principal
│   │   │   ├── blankLayout.blade.php
│   │   │   ├── commonMaster.blade.php
│   │   │   └── [Otros layouts]
│   │   ├── public/                  # Vistas públicas
│   │   │   └── home.blade.php       # Página de inicio
│   │   ├── auth/                    # Vistas de autenticación
│   │   ├── _partials/               # Componentes reutilizables
│   │   ├── policy.blade.php         # Política de privacidad
│   │   └── terms.blade.php          # Términos de servicio
│   └── [Otros recursos]
│
├── 📁 routes/                       # Definición de rutas
│   ├── public.php                   # ⭐ Rutas públicas (ACTIVAS)
│   ├── api.php                      # Rutas API
│   ├── web.php                      # Rutas web desactivadas
│   ├── channels.php                 # Broadcasting
│   └── console.php                  # Comandos de consola
│
├── 📁 public/                       # Raíz web pública
│   ├── index.php                    # Punto de entrada
│   ├── css/                         # Estilos compilados
│   ├── js/                          # Scripts compilados
│   ├── images/                      # Imágenes
│   ├── assets/                      # Assets adicionales
│   └── mix-manifest.json            # Manifiesto de webpack mix
│
├── 📁 storage/                      # Almacenamiento
│   ├── app/                         # Archivos de aplicación
│   ├── framework/                   # Cache y sesiones
│   └── logs/                        # Archivos de log
│
├── 📁 tests/                        # Pruebas (PHPUnit)
│   ├── Feature/                     # Pruebas funcionales
│   └── Unit/                        # Pruebas unitarias
│
├── 📁 vendor/                       # Dependencias del compositor
│   └── [Librerías instaladas]
│
├── 📄 .env                          # ⭐ Variables de entorno (EDITABLE)
├── 📄 .env.example                  # Ejemplo de configuración
├── 📄 composer.json                 # Dependencias PHP
├── 📄 package.json                  # Dependencias NPM
├── 📄 webpack.mix.js                # Configuración de Webpack Mix
├── 📄 phpunit.xml                   # Configuración de pruebas
├── 📄 docker-compose.yml            # Configuración Docker
├── 📄 artisan                       # CLI de Laravel
└── 📄 README.md                     # Información del proyecto

```

---

## 🔧 Tecnologías Utilizadas

### Backend
| Tecnología | Versión | Propósito |
|-----------|---------|----------|
| **Laravel** | 9.x | Framework web principal |
| **PHP** | 8.0.2+ | Lenguaje de programación |
| **MySQL** | 5.7+ | Base de datos relacional |
| **Jetstream** | 2.8.5 | Autenticación y gestión de equipos |
| **Livewire** | 2.5+ | Componentes interactivos |
| **Sanctum** | 2.14+ | Autenticación de API |

### Frontend
| Tecnología | Versión | Propósito |
|-----------|---------|----------|
| **Bootstrap** | 5.2.3 | Framework CSS |
| **Tailwind CSS** | - | Utilidades de estilos |
| **Alpine.js** | 3.9.0 | JavaScript reactivo ligero |
| **Font Awesome** | 6.2.0 | Iconos |
| **ApexCharts** | 3.28.5 | Gráficos y estadísticas |
| **DataTables** | 1.13.1 | Tablas interactivas |
| **FullCalendar** | 6.0.3 | Calendario |

### Herramientas de Desarrollo
| Herramienta | Propósito |
|-----------|----------|
| **Composer** | Gestor de dependencias PHP |
| **NPM / Node.js** | Gestor de dependencias frontend |
| **Webpack Mix** | Compilación de assets |
| **PHPUnit** | Testing unitario |
| **Docker** | Containerización |

---

## ⚙️ Configuración y Ambiente

### Archivo .env (Variables de Entorno)

```env
# Aplikación
APP_NAME=Laravel
APP_ENV=local                    # local | production
APP_KEY=base64:...              # Clave de encriptación
APP_DEBUG=true                  # true | false
APP_URL=http://localhost        # URL de la aplicación

# Logs
LOG_CHANNEL=stack
LOG_LEVEL=debug                 # Nivel de logging

# 🗄️ BASE DE DATOS (EDITABLE)
DB_CONNECTION=mysql             # Tipo de BD
DB_HOST=127.0.0.1              # Host del servidor MySQL
DB_PORT=3306                    # Puerto MySQL
DB_DATABASE=portafolio_laravel  # Nombre de la BD
DB_USERNAME=root                # Usuario MySQL
DB_PASSWORD=                    # Contraseña MySQL (vacía por defecto)

# Cache y Sesiones
CACHE_DRIVER=file
SESSION_DRIVER=database         # database | file | cookie
QUEUE_CONNECTION=sync

# Correo
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_FROM_ADDRESS=hello@example.com

# Servicios externos
PUSHER_APP_ID=
PUSHER_APP_KEY=
PUSHER_APP_SECRET=
```

### Conexión a Base de Datos

**Tipo:** MySQL  
**Host:** 127.0.0.1 (localhost)  
**Puerto:** 3306  
**Base de datos:** `portafolio_laravel`  
**Usuario:** `root`  
**Contraseña:** (vacía)

---

## 🗄️ Base de Datos

### Esquema General

```sql
-- USUARIOS Y AUTENTICACIÓN
users                           -- Tabla principal de usuarios
password_resets                 -- Recuperación de contraseñas
personal_access_tokens          -- Tokens API Sanctum
sessions                        -- Sesiones de usuario
failed_jobs                     -- Trabajos fallidos

-- EQUIPOS (Jetstream)
teams                           -- Equipos de usuarios
team_user                       -- Relación usuarios-equipos
team_invitations                -- Invitaciones a equipos
```

### Tablas de la Base de Datos

#### 1️⃣ **Tabla: users**
```sql
CREATE TABLE users (
    id              BIGINT PRIMARY KEY AUTO_INCREMENT,
    name            VARCHAR(255) NOT NULL,
    email           VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password        VARCHAR(255) NOT NULL,
    remember_token  VARCHAR(100) NULL,
    current_team_id BIGINT NULL,
    profile_photo_path VARCHAR(2048) NULL,
    two_factor_secret TEXT NULL,
    two_factor_recovery_codes TEXT NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

**Propósito:** Almacena información de los usuarios registrados  
**Campos principales:**
- `id` - Identificador único
- `name` - Nombre del usuario
- `email` - Correo electrónico (único)
- `password` - Contraseña encriptada
- `current_team_id` - ID del equipo actual (Jetstream)
- `profile_photo_path` - Ruta de foto de perfil
- `two_factor_secret` - Autenticación de dos factores

---

#### 2️⃣ **Tabla: password_resets**
```sql
CREATE TABLE password_resets (
    email VARCHAR(255) NOT NULL PRIMARY KEY,
    token VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL
);
```

**Propósito:** Gestiona tokens para recuperación de contraseñas  
**Campos:**
- `email` - Correo del usuario
- `token` - Token de recuperación
- `created_at` - Fecha de creación

---

#### 3️⃣ **Tabla: personal_access_tokens**
```sql
CREATE TABLE personal_access_tokens (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    tokenable_type VARCHAR(255) NOT NULL,
    tokenable_id BIGINT NOT NULL,
    name VARCHAR(255) NOT NULL,
    token VARCHAR(64) NOT NULL UNIQUE,
    abilities TEXT NULL,
    last_used_at TIMESTAMP NULL,
    expires_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

**Propósito:** Autenticación de API con Sanctum  
**Campos:**
- `token` - Token de acceso único
- `abilities` - Permisos del token
- `expires_at` - Fecha de expiración

---

#### 4️⃣ **Tabla: sessions**
```sql
CREATE TABLE sessions (
    id VARCHAR(255) PRIMARY KEY,
    user_id BIGINT NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    payload LONGTEXT NOT NULL,
    last_activity INT NOT NULL
);
```

**Propósito:** Gestión de sesiones de usuario  
**Campos:**
- `id` - ID de sesión
- `user_id` - Usuario asociado
- `payload` - Datos de sesión

---

#### 5️⃣ **Tabla: failed_jobs**
```sql
CREATE TABLE failed_jobs (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    uuid VARCHAR(255) NOT NULL UNIQUE,
    connection VARCHAR(255) NOT NULL,
    queue VARCHAR(255) NOT NULL,
    payload LONGTEXT NOT NULL,
    exception LONGTEXT NOT NULL,
    failed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

**Propósito:** Registro de trabajos en cola que fallaron  
**Campos:**
- `uuid` - Identificador único del trabajo
- `payload` - Datos del trabajo
- `exception` - Error ocurrido

---

### Relaciones de Datos

```
┌─────────────────────────────────────────────┐
│                  USUARIOS                    │
├─────────────────────────────────────────────┤
│ id                                          │
│ name (Nombre completo)                      │
│ email (Correo electrónico)                  │
│ password (Contraseña encriptada)            │
│ profile_photo_path (Foto de perfil)        │
│ two_factor_secret (Autenticación 2FA)      │
│ created_at / updated_at                    │
└────────────┬────────────────────────────────┘
             │ 1:N (Un usuario puede tener muchas sesiones)
             │
             ▼
┌─────────────────────────────────────────────┐
│                  SESIONES                    │
├─────────────────────────────────────────────┤
│ id (ID de sesión)                          │
│ user_id (FK → users.id)                    │
│ payload (Datos de sesión)                   │
│ last_activity (Última actividad)            │
└─────────────────────────────────────────────┘
```

---

## 🔌 Componentes Backend

### Controllers - Controladores

#### **PublicController.php**
📍 Ubicación: `app/Http/Controllers/PublicController.php`

```php
<?php
namespace App\Http\Controllers;

class PublicController extends Controller
{
    // Página de inicio - Información sobre el desarrollador
    public function index()
    {
        return view('public.home');
    }
    
    // Página de experiencia/CV
    public function resume()
    {
        return view('public.resume');
    }
    
    // Página de trabajos/proyectos
    public function jobs()
    {
        return view('public.jobs');
    }
    
    // Página de blog
    public function blog()
    {
        return view('public.blog');
    }
    
    // Página de contacto
    public function contact()
    {
        return view('public.contact');
    }
}
```

**Responsabilidades:**
- ✅ Renderizar vistas públicas
- 🔲 Gestionar datos dinámicos (todavía no implementado)
- 🔲 Validar formularios de contacto (todavía no implementado)

---

### Models - Modelos Eloquent

#### **User.php**
📍 Ubicación: `app/Models/User.php`

```php
<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;      // Tokens para API
    use HasProfilePhoto;   // Foto de perfil
    use Notifiable;        // Notificaciones
    use TwoFactorAuthenticatable; // Autenticación de dos factores
    
    protected $fillable = [
        'name',    // Nombre del usuario
        'email',   // Correo electrónico
        'password' // Contraseña
    ];
    
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes'
    ];
}
```

**Atributos y Métodos:**
- `fillable` - Campos que pueden ser asignados masivamente
- `hidden` - Campos que se ocultan en JSON
- Hereda métodos de autenticación de Laravel

---

### Providers - Proveedores de Servicio

#### **RouteServiceProvider.php**
Define cómo se cargan las rutas de la aplicación.

```php
// ✅ ACTUALMENTE: Carga rutas de public.php
Route::middleware('web')
    ->namespace($this->namespace)
    ->group(base_path('routes/public.php'));

// 🔲 COMENTADO: Las rutas web.php están desactivadas
```

---

## 🎨 Componentes Frontend

### Vistas Principales

```
resources/views/
├── 📄 public/
│   └── home.blade.php           ⭐ Página principal del portafolio
├── 📄 layouts/
│   ├── main.blade.php           # Layout principal
│   ├── blankLayout.blade.php    # Layout sin decoraciones
│   └── commonMaster.blade.php   # Layout común
├── 📄 auth/                     # Vistas de autenticación
│   ├── login.blade.php
│   ├── register.blade.php
│   └── [Otras vistas auth]
├── 📄 policy.blade.php          # Términos y políticas
└── 📄 terms.blade.php           # Términos de servicio
```

### Vista Principal: home.blade.php

**Estructura:**
```blade
@extends('layouts.main')

<!-- HEADER CON INFORMACIÓN PERSONAL -->
- Logo/Foto de perfil
- Nombre: "Ismael Catalá Gil"
- Puesto: "Software Developer"
- Enlaces a redes sociales (Facebook, Twitter, LinkedIn, Dribbble)

<!-- INFORMACIÓN PERSONAL -->
- Teléfono: +123 456 7890
- Email: example@mail.com
- Dirección: Madrid, España
- Fecha de nacimiento: 24 Sept, 1987

<!-- BOTÓN DE DESCARGA -->
- Descargar CV (PDF)

<!-- SECCIONES ADICIONALES -->
- Habilidades/Skills
- Experiencia laboral
- Proyectos realizados
```

---

## 🛣️ Rutas y Navegación

### Rutas Públicas (routes/public.php)

| Método | Ruta | Controlador | Nombre | Descripción |
|--------|------|-----------|--------|-------------|
| GET | `/` | PublicController@index | home | Página principal |
| GET | `/resume` | PublicController@resume | resume | Experiencia/CV |
| GET | `/jobs` | PublicController@jobs | jobs | Proyectos/Trabajos |
| GET | `/blog` | PublicController@blog | blog | Blog |
| GET | `/contact` | PublicController@contact | contact | Contacto |

⚠️ **Nota:** Todas las rutas actualmente apuntan a la vista `public.home` excepto por sus nombres.

### URLs Accesibles

```
http://localhost/              → Página de inicio
http://localhost/resume        → CV/Experiencia
http://localhost/jobs          → Proyectos
http://localhost/blog          → Blog
http://localhost/contact       → Formulario de contacto
```

---

## 🔐 Autenticación y Seguridad

### Sistema de Autenticación

**Framework:** Laravel Jetstream + Fortify

**Características:**
- ✅ Registro de usuarios
- ✅ Login seguro
- ✅ Recuperación de contraseña
- ✅ Autenticación de dos factores (2FA)
- ✅ Gestión de sesiones
- ✅ Tokens API (Sanctum)

### Middleware

Los siguientes middleware protegen las rutas:
- `web` - Middleware para rutas web
- `auth` - Requiere usuario autenticado
- `guest` - Solo usuarios no autenticados

### Encriptación

- **Contraseñas:** Algoritmo `bcrypt`
- **Datos sensibles:** Encriptación con key de `APP_KEY`
- **Tokens API:** Sanctum (tokens personales)

---

## 📝 Guía de Edición de Datos

### 🔄 Flujo de Datos: Frontend ← → Base de Datos

```
┌──────────────────────────────────────────────────────────┐
│                    USUARIO ACCEDE                         │
├──────────────────────────────────────────────────────────┤
│  http://localhost/ (Página pública)                      │
│       ↓                                                   │
│  PublicController@index()                               │
│       ↓                                                   │
│  VISTA: resources/views/public/home.blade.php           │
│       ↓                                                   │
│  INFORMACIÓN (actualmente HARDCODEADA)                  │
│  - Nombre: Ismael Catalá Gil                            │
│  - Email: example@mail.com                              │
│  - Teléfono: +123 456 7890                             │
│  - Ubicación: Madrid, España                            │
└──────────────────────────────────────────────────────────┘
```

### ✏️ Cómo Editar Información del Portafolio

#### **Opción 1: Edición Directa en Vistas** (Rápida)

📄 Archivo: `resources/views/public/home.blade.php`

**Cambiar Nombre:**
```blade
<h2 class="mt-6 mb-1 text-[26px] font-semibold dark:text-white">
    Ismael Catalá Gil  <!-- 👈 CAMBIAR AQUÍ -->
</h2>
```

**Cambiar Email:**
```blade
<p class="dark:text-white">example@mail.com</p>  <!-- 👈 CAMBIAR AQUÍ -->
```

**Cambiar Teléfono:**
```blade
<p class="dark:text-white">+123 456 7890</p>  <!-- 👈 CAMBIAR AQUÍ -->
```

**Cambiar Ubicación:**
```blade
<p class="dark:text-white">Madrid, España</p>  <!-- 👈 CAMBIAR AQUÍ -->
```

**Cambiar Fecha de Nacimiento:**
```blade
<p class="dark:text-white">24 Sept, 1987</p>  <!-- 👈 CAMBIAR AQUÍ -->
```

---

#### **Opción 2: Edición desde Base de Datos** (Recomendado)

Este es el método correcto para una aplicación dinámica.

**Paso 1: Crear una tabla de perfiles**

```sql
CREATE TABLE profiles (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL UNIQUE,
    bio TEXT,
    phone VARCHAR(20),
    address VARCHAR(255),
    date_of_birth DATE,
    profile_title VARCHAR(255),
    photo_url VARCHAR(255),
    cv_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

**Paso 2: Crear migración**

```bash
php artisan make:migration create_profiles_table
```

**Paso 3: Crear modelo**

```bash
php artisan make:model Profile
```

En `app/Models/Profile.php`:
```php
<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'user_id', 'bio', 'phone', 'address',
        'date_of_birth', 'profile_title', 'photo_url', 'cv_url'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
```

**Paso 4: Actualizar Controlador**

```php
<?php
namespace App\Http\Controllers;

use App\Models\Profile;

class PublicController extends Controller
{
    public function index()
    {
        $profile = Profile::first(); // Obtener perfil de BD
        return view('public.home', ['profile' => $profile]);
    }
}
```

**Paso 5: Actualizar Vista**

```blade
<h2 class="mt-6 mb-1 text-[26px] font-semibold dark:text-white">
    {{ $profile->name ?? 'Ismael Catalá Gil' }}
</h2>

<p class="dark:text-white">{{ $profile->phone ?? '+123 456 7890' }}</p>
<p class="dark:text-white">{{ $profile->address ?? 'Madrid, España' }}</p>
```

---

### 📊 Tablas Recomendadas para Ampliar el Proyecto

#### **Tabla: portfolios** (Proyectos)
```sql
CREATE TABLE portfolios (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    image_url VARCHAR(255),
    demo_url VARCHAR(255),
    github_url VARCHAR(255),
    technologies VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

#### **Tabla: posts** (Blog)
```sql
CREATE TABLE posts (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content LONGTEXT,
    image_url VARCHAR(255),
    published_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

#### **Tabla: contact_messages** (Contacto)
```sql
CREATE TABLE contact_messages (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## 🚀 Operaciones Comunes en Base de Datos

### Acceder a MySQL

```bash
# Local
mysql -u root -p
# (presionar Enter si no hay contraseña)

# Luego dentro de MySQL
USE portafolio_laravel;

# Ver tablas
SHOW TABLES;

# Ver estructura de tabla
DESCRIBE users;

# Ver usuarios
SELECT * FROM users;
```

### Usar Artisan Tinker (Consola Interactiva)

```bash
php artisan tinker

# Crear usuario
>>> $user = new App\Models\User();
>>> $user->name = 'Tu Nombre';
>>> $user->email = 'tuemail@example.com';
>>> $user->password = bcrypt('password123');
>>> $user->save();

# Obtener usuario
>>> App\Models\User::first();

# Actualizar usuario
>>> $user = App\Models\User::first();
>>> $user->name = 'Nuevo Nombre';
>>> $user->save();
```

---

## 📦 Instalación y Setup Inicial

```bash
# 1. Clonar o descargar proyecto
cd portafolio-practica

# 2. Instalar dependencias PHP
composer install

# 3. Instalar dependencias Node
npm install

# 4. Copiar archivo .env
cp .env.example .env

# 5. Generar clave de aplicación
php artisan key:generate

# 6. Migrar base de datos
php artisan migrate

# 7. Compilar assets
npm run dev

# 8. Iniciar servidor
php artisan serve

# 9. Acceder en navegador
# http://localhost:8000
```

---

## 🔗 Enlaces Rápidos de Referencia

| Acción | Comando |
|--------|---------|
| Crear modelo | `php artisan make:model NombreModelo` |
| Crear controlador | `php artisan make:controller NombreControlador` |
| Crear migración | `php artisan make:migration create_tabla_table` |
| Ver rutas | `php artisan route:list` |
| Limpiar cache | `php artisan cache:clear` |
| Compilar frontend | `npm run production` |
| Ver logs | `tail -f storage/logs/laravel.log` |

---

## 📞 Contacto y Soporte

**Desarrollador:** Ismael Catalá Gil  
**Correo:** example@mail.com  
**Teléfono:** +123 456 7890  
**Ubicación:** Madrid, España

---

## 📄 Notas Finales

⚠️ **Estado Actual del Proyecto:**
- El proyecto está en fase de desarrollo
- La información se muestra hardcodeada en las vistas
- Se recomienda implementar la base de datos para dinamizar contenido
- El panel de administración con Jetstream está disponible

✅ **Próximos Pasos Recomendados:**
1. Implementar tablas adicionales en BD (profiles, posts, portfolios)
2. Crear un panel de administración para editar contenido
3. Implementar formulario de contacto dinámico
4. Crear sección de blog completa
5. Mejorar validación en frontend y backend

---

**Documento generado:** 28 de Mayo de 2026  
**Versión:** 1.0  
**Status:** ✅ Listo para Edición
