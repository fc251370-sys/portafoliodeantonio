# 🌐 Portafolio Personal — Laravel 9

Portafolio web personal con panel de administración para gestionar dinámicamente la sección **"Sobre Mi"** desde una base de datos MySQL.

---

## 🚀 Instalación desde GitHub

### 1. Clonar el repositorio

```bash
git clone https://github.com/fc251370-sys/portafoliodeantonio.git
cd portafoliodeantonio
```

### 2. Instalar dependencias PHP

```bash
composer install
```

### 3. Instalar dependencias Node.js

```bash
npm install
```


### 7. Ejecutar las migraciones

```bash
php artisan migrate
```




### 10. Iniciar el servidor local

```bash
php artisan serve
```

Accede en: **http://localhost:8000**

---

## 👤 Crear el usuario administrador

> ⚠️ **IMPORTANTE — Problema con contraseñas en texto plano**
>
> Laravel **NO guarda las contraseñas en texto plano**. Si escribes directamente `12345678` en la base de datos, el login **nunca funcionará** porque Laravel compara tu contraseña contra un hash `bcrypt`.
>
> Una contraseña correctamente encriptada se ve así:
> ```
> $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
> ```
> y NO así:
> ```
> 12345678
> ```


## 🔑 Acceder al Panel de Administración

### Paso 1 — Ir al login

```
http://localhost:8000/login
```

### Paso 2 — Ingresar tus credenciales

Usa el **email** y **contraseña** que definiste al crear tu usuario en Tinker.

### Paso 3 — Acceder al panel admin

Una vez autenticado, ve directamente a:

```
http://localhost:8000/admin
```

---


El problema es que guarda la contraseña en texto plano.

Laravel NO guarda passwords así:

12345678

Laravel guarda passwords encriptadas con bcrypt.

Por eso el login dice:

credenciales no coinciden

porque intenta comparar:

12345678

contra un hash bcrypt.

el usuario de prueva actualmente tiene esto:

password = 12345678

y debería verse algo así:

$2y$10$kjsdfhksjdfhksjdf...
✅ SOLUCIÓN RÁPIDA

En phpMyAdmin ejecuta esto:

## importante para iniciar sesion utilizar informacion propio y si es nesesario pedir ayuda chat gpt con la creacion de el hash de la contraseña
UPDATE users
SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
WHERE email = 'antoniofernandez07082006@gmail.com';

Ese hash corresponde a:

password

Entonces podrás entrar con:

Email:
antoniofernandez07082006@gmail.com

Password:
password


##################################

## 🛠️ Panel Admin — ¿Qué puedes gestionar?

| Sección | URL | Descripción |
|---|---|---|
| Dashboard | `/admin` | Vista general con estadísticas |
| Editar Perfil | `/admin/profile/edit` | Nombre, bio, foto, CV, redes sociales, footer |
| Servicios | `/admin/services` | Listar todos los servicios |
| Nuevo Servicio | `/admin/services/create` | Crear servicio con ícono Font Awesome |

### Desde el panel puedes editar:
- ✅ Nombre y apellido
- ✅ Título profesional
- ✅ Biografía (texto "Sobre Mi")
- ✅ Teléfono, email, dirección
- ✅ Fecha de nacimiento
- ✅ Foto de perfil (JPG, PNG, WEBP)
- ✅ CV en PDF descargable
- ✅ Facebook, Twitter, LinkedIn, GitHub, Instagram, YouTube
- ✅ Texto del footer
- ✅ Servicios "¿Qué hago?" (CRUD completo)

---

## 🗂️ Estructura de la base de datos

### Tabla `profiles`
| Campo | Tipo | Descripción |
|---|---|---|
| `first_name` | string | Nombre |
| `last_name` | string | Apellido |
| `title` | string | Título profesional |
| `bio` | text | Biografía |
| `phone` | string | Teléfono |
| `email` | string | Email público |
| `address` | string | Dirección |
| `date_of_birth` | date | Fecha de nacimiento |
| `photo_path` | string | Ruta a la foto de perfil |
| `cv_path` | string | Ruta al CV PDF |
| `facebook_url` | string | URL de Facebook |
| `twitter_url` | string | URL de Twitter |
| `linkedin_url` | string | URL de LinkedIn |
| `github_url` | string | URL de GitHub |
| `instagram_url` | string | URL de Instagram |
| `youtube_url` | string | URL de YouTube |
| `footer_text` | string | Texto del footer |

### Tabla `services`
| Campo | Tipo | Descripción |
|---|---|---|
| `title` | string | Título del servicio |
| `description` | text | Descripción |
| `icon` | string | Clase Font Awesome (ej: `fa-solid fa-code`) |
| `order` | integer | Orden de aparición |
| `is_active` | boolean | Visible en el portafolio |

---

## 📦 Tecnologías

- **Backend:** Laravel 9 + PHP 8
- **Frontend:** Blade + TailwindCSS + jQuery
- **Base de datos:** MySQL
- **Autenticación:** Laravel Jetstream + Fortify
- **Almacenamiento:** `Storage::disk('public')`

---

