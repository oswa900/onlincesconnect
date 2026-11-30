# OnLincesConnect

Plataforma web de tutorías académicas desarrollada en **PHP** bajo arquitectura **MVC**, con panel administrativo, control de acceso basado en roles y permisos (RBAC), API REST y notificaciones por correo electrónico.

## Características principales

- **Autenticación y Seguridad (RBAC)**: Registro, inicio de sesión, recuperación de contraseña por token y verificación de permisos por rol.
- **Gestión de Tutorías**: Búsqueda de tutores, agendamiento de sesiones, sala de sesión, certificaciones, disponibilidad y logros.
- **Panel Administrativo (`admin/`)**: Administración de usuarios, materias, categorías, estadísticas y moderación.
- **API REST (`api/v1/`)**: Endpoints JSON para estadísticas, notificaciones y consumo dinámico desde el frontend.
- **Notificaciones por Correo**: Envío de correos transaccionales (bienvenida y recuperación de contraseña) mediante **PHPMailer**.

## Estructura del proyecto

```text
onlincesconnect/
├── admin/          # Panel de administración
├── api/            # Endpoints REST (v1)
├── classes/        # Clases base (Sistema/BD, Mailer)
├── config/         # Autenticación y configuración (config.php ignorado en Git)
├── controllers/    # Controladores MVC
├── models/         # Modelos de datos (PDO)
├── views/          # Vistas PHP
├── css/ & js/      # Recursos estáticos del frontend
└── .env.example    # Plantilla de variables de entorno SMTP
```

## Configuración local

1. Clona el repositorio y configura tu servidor local (Apache/Nginx + PHP 8+ + MySQL).
2. Crea tu archivo `config/config.php` con las constantes de conexión a la base de datos (`DBUSER`, `DBPASSWORD`, DSN).
3. Copia `.env.example` a `.env` y define tus credenciales SMTP para PHPMailer.
4. Ejecuta `migrate.php` si necesitas inicializar el esquema de la base de datos.
