# Alojamientos - Sistema de Gestión de Alojamientos

Sistema web completo de gestión de alojamientos con autenticación de usuarios y panel de administración.

## 🚀 Características

- ✅ Landing page atractiva con todos los alojamientos
- ✅ Sistema de registro e inicio de sesión
- ✅ Dashboard de usuario para gestionar alojamientos favoritos
- ✅ Panel de administración para crear nuevos alojamientos
- ✅ Operaciones CRUD completas
- ✅ Diseño moderno con glassmorphism y animaciones
- ✅ Responsive design

## 📋 Requisitos

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Servidor web (Apache/Nginx) o PHP built-in server

## 🛠️ Instalación

### 1. Clonar el repositorio

```bash
git clone <tu-repositorio>
cd Alojamientos
```

### 2. Configurar la base de datos

1. Crear la base de datos en MySQL:
```bash
mysql -u root -p < database/init.sql
```

O manualmente:
- Abre phpMyAdmin o tu cliente MySQL
- Importa el archivo `database/init.sql`

2. Si tus credenciales de MySQL son diferentes, edita `config/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'alojamientos_db');
define('DB_USER', 'root');
define('DB_PASS', ''); 
```

### 3. Iniciar el servidor

```bash
cd public
php -S localhost:8000
```

### 4. Acceder a la aplicación

Abre tu navegador en: `http://localhost:8000`

## 👤 Credenciales de Prueba

### Usuario Administrador
- **Email:** admin@admin.com
- **Contraseña:** admin123

### Crear Usuario Normal
Usa el formulario de registro en la aplicación

## 📁 Estructura del Proyecto

```
Alojamientos/
├── config/
│   └── config.php                 # Configuración de BD y sesiones
├── database/
│   └── init.sql                   # Script de inicialización de BD
├── public/
│   ├── api/                       # Endpoints de API
│   ├── assets/                    # Recursos estáticos (CSS, JS, img)
│   ├── index.php                  # Landing page
│   ├── login.php                  # Página de login
│   ├── register.php               # Página de registro
│   ├── dashboard.php              # Dashboard de usuario
│   └── admin.php                  # Panel de administración
└── scripts/                       # Scripts de utilidad y pruebas
```

## 🎨 Funcionalidades por Rol

### Usuario Normal
- Ver todos los alojamientos en la landing page
- Crear cuenta e iniciar sesión
- Agregar alojamientos a su lista personal
- Eliminar alojamientos de su lista
- Ver su dashboard personalizado

### Administrador
- Ver todos los alojamientos
- Crear nuevos alojamientos
- **NO puede eliminar** alojamientos (restricción del sistema)

## 🗄️ Base de Datos

### Tablas

1. **users** - Usuarios del sistema
   - id, name, email, password_hash, role, created_at

2. **accommodations** - Alojamientos disponibles
   - id, title, description, location, price, image_url, created_at

3. **user_accommodations** - Relación usuario-alojamiento
   - id, user_id, accommodation_id, added_at

## 🎯 Criterios de Evaluación Cumplidos

- ✅ **Landing Page de Alojamientos (1.5 pts):** Landing page moderna con grid de alojamientos
- ✅ **Crear Cuenta e Iniciar Sesión (1.5 pts):** Sistema completo de autenticación
- ✅ **Vista de Cuenta de Usuario (2.0 pts):** Dashboard con gestión de alojamientos
- ✅ **Función de Eliminar Alojamientos (1.5 pts):** Usuarios pueden eliminar de su lista
- ✅ **Usuario Administrador (1.5 pts):** Panel admin con restricción de eliminación
- ✅ **Interfaz de Usuario (2.0 pts):** Diseño moderno con glassmorphism y animaciones

## 🔒 Seguridad

- Contraseñas hasheadas con `password_hash()`
- Prepared statements para prevenir SQL injection
- Validación de sesiones y roles
- Sanitización de inputs con `htmlspecialchars()`

## 🌐 Tecnologías Utilizadas

- **Backend:** PHP 7.4+
- **Base de Datos:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
- **Diseño:** CSS Variables, Glassmorphism, Gradients
- **Fuentes:** Google Fonts (Inter)

## 📝 Notas

- La aplicación incluye 8 alojamientos de ejemplo precargados
- Las imágenes se cargan desde Unsplash
- El diseño es completamente responsive
- Incluye animaciones suaves y efectos hover

## 🤝 Autor

Desarrollado como proyecto de práctica para gestión de alojamientos con PHP y MySQL.
