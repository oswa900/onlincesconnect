<?php
require_once __DIR__ . '/../config/auth.php';
Auth::requerirPermiso('admin_panel');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel de Administración - OnLincesConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0d0d0d;
            color: #fff;
            font-family: 'Segoe UI', sans-serif;
        }
        .header-panel {
            background: linear-gradient(135deg, #0a2e1e 0%, #0d0d0d 100%);
            border-bottom: 2px solid #00FF88;
            padding: 2rem 0 1.5rem;
            margin-bottom: 2.5rem;
        }
        .header-panel h1 {
            color: #00FF88;
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .header-panel p {
            color: #aaa;
            font-size: 0.95rem;
        }
        .crud-card {
            background: #161616;
            border: 1px solid #2a2a2a;
            border-radius: 14px;
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
            text-decoration: none;
            color: #fff;
            display: block;
            padding: 1.8rem 1.5rem;
            height: 100%;
        }
        .crud-card:hover {
            transform: translateY(-4px);
            border-color: #00FF88;
            box-shadow: 0 0 20px rgba(0, 255, 136, 0.15);
            color: #fff;
        }
        .crud-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            display: block;
        }
        .crud-card h5 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.4rem;
            color: #00FF88;
        }
        .crud-card p {
            font-size: 0.82rem;
            color: #888;
            margin-bottom: 0;
            line-height: 1.4;
        }
        .badge-table {
            background-color: #1e3a2e;
            color: #00FF88;
            font-size: 0.7rem;
            border-radius: 6px;
            padding: 2px 8px;
            margin-top: 0.6rem;
            display: inline-block;
        }
        .footer-panel {
            margin-top: 3rem;
            border-top: 1px solid #1e1e1e;
            padding-top: 1rem;
            color: #555;
            font-size: 0.82rem;
        }
    </style>
</head>
<body>

<div class="header-panel text-center">
    <div class="container">
        <span style="font-size: 2.5rem;">⚙️</span>
        <h1 class="mt-2">Panel de Administración</h1>
        <p>OnLincesConnect · TecNM Celaya · Gestión de catálogos del sistema</p>
        <div class="mt-3">
            <span class="badge bg-secondary">Usuario: <?= htmlspecialchars($_SESSION['usuario_nombre']) ?></span>
            <span class="badge bg-primary">Rol: <?= htmlspecialchars($_SESSION['rol_nombre']) ?></span>
            <a href="../controllers/auth.php?accion=logout" class="btn btn-outline-danger btn-sm ms-3">Cerrar Sesión</a>
        </div>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">

        <!-- ===== SEGURIDAD Y USUARIOS ===== -->
        
        <!-- Usuarios -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="../controllers/usuario.php?accion=leer" class="crud-card" style="border-color: #4a4a4a;">
                <span class="crud-icon">🧑‍🎓</span>
                <h5>Usuarios y Alumnos</h5>
                <p>Gestión del directorio de usuarios de la plataforma.</p>
                <span class="badge-table">tabla: usuario</span>
            </a>
        </div>

        <!-- Roles -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="../controllers/rol.php?accion=leer" class="crud-card" style="border-color: #4a4a4a;">
                <span class="crud-icon">👤</span>
                <h5>Roles de Usuario</h5>
                <p>Tipos de usuario: alumno, tutor, admin.</p>
                <span class="badge-table">tabla: rol</span>
            </a>
        </div>

        <!-- Permisos -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="../controllers/permiso.php?accion=leer" class="crud-card" style="border-color: #4a4a4a;">
                <span class="crud-icon">🔑</span>
                <h5>Permisos</h5>
                <p>Acciones permitidas en el sistema (ej. crear_usuario).</p>
                <span class="badge-table">tabla: permiso</span>
            </a>
        </div>

        <!-- Asignación Rol-Permiso -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="../controllers/rol_permiso.php?accion=leer" class="crud-card" style="border-color: #4a4a4a;">
                <span class="crud-icon">🛡️</span>
                <h5>Asignar Permisos</h5>
                <p>Configurar qué permisos tiene cada rol del sistema.</p>
                <span class="badge-table">tabla: rol_permiso</span>
            </a>
        </div>
        
        <!-- ===== MÓDULOS OPERATIVOS ===== -->

        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="../controllers/perfil_tutor.php?accion=leer" class="crud-card" style="border-color: #2196F3;">
                <span class="crud-icon">🎓</span>
                <h5>Perfiles de Tutor</h5>
                <p>Gestión de tutores, sesiones dadas y calificaciones.</p>
                <span class="badge-table">tabla: perfil_tutor</span>
            </a>
        </div>

        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="../controllers/tutor_materia.php?accion=leer" class="crud-card" style="border-color: #2196F3;">
                <span class="crud-icon">🎯</span>
                <h5>Tutor-Materia</h5>
                <p>Asignación de las asignaturas que imparte cada tutor.</p>
                <span class="badge-table">tabla: tutor_materia</span>
            </a>
        </div>

        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="../controllers/certificacion_tutor.php?accion=leer" class="crud-card" style="border-color: #2196F3;">
                <span class="crud-icon">📜</span>
                <h5>Certificaciones</h5>
                <p>Documentos que avalan la experiencia de los tutores.</p>
                <span class="badge-table">tabla: certificacion_tutor</span>
            </a>
        </div>

        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="../controllers/disponibilidad.php?accion=leer" class="crud-card" style="border-color: #2196F3;">
                <span class="crud-icon">🕒</span>
                <h5>Disponibilidad</h5>
                <p>Horarios y bloques de tiempo de los tutores.</p>
                <span class="badge-table">tabla: disponibilidad</span>
            </a>
        </div>

        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="../controllers/tutoria.php?accion=leer" class="crud-card" style="border-color: #ff9800;">
                <span class="crud-icon">📅</span>
                <h5>Agenda Tutorías</h5>
                <p>Maestro transaccional de sesiones entre alumnos y tutores.</p>
                <span class="badge-table">tabla: tutoria</span>
            </a>
        </div>

        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="../controllers/resena.php?accion=leer" class="crud-card" style="border-color: #ff9800;">
                <span class="crud-icon">⭐</span>
                <h5>Reseñas</h5>
                <p>Feedback y estrellas para las diferentes tutorías impartidas.</p>
                <span class="badge-table">tabla: resena</span>
            </a>
        </div>

        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="../controllers/usuario_logro.php?accion=leer" class="crud-card" style="border-color: #9c27b0;">
                <span class="crud-icon">🎖️</span>
                <h5>Logros de Usuario</h5>
                <p>Asignación y desbloqueo de insignias por alumno.</p>
                <span class="badge-table">tabla: usuario_logro</span>
            </a>
        </div>

        <!-- ===== CATÁLOGOS BASE Y CONFIGURACIÓN ===== -->
        <div class="col-12 mt-5">
            <h4 style="color: #aaa; border-bottom: 1px solid #2a2a2a; padding-bottom: 0.5rem; margin-bottom: 1.5rem;">⚙️ Catálogos Base</h4>
        </div>

        <!-- Categorías -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="../controllers/categoria.php?accion=leer" class="crud-card">
                <span class="crud-icon">🗂️</span>
                <h5>Categorías</h5>
                <p>Agrupaciones de materias y contenidos del sistema.</p>
                <span class="badge-table">tabla: categoria</span>
            </a>
        </div>

        <!-- Logros -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="../controllers/logro.php?accion=leer" class="crud-card">
                <span class="crud-icon">🏆</span>
                <h5>Logros</h5>
                <p>Medallas y recompensas XP que los usuarios pueden obtener.</p>
                <span class="badge-table">tabla: logro</span>
            </a>
        </div>

        <!-- Materias -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="../controllers/materia.php?accion=leer" class="crud-card">
                <span class="crud-icon">📚</span>
                <h5>Materias</h5>
                <p>Asignaturas disponibles para tutorías, con semestre asignado.</p>
                <span class="badge-table">tabla: materia</span>
            </a>
        </div>

        <!-- Días de la Semana -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="../controllers/dia_semana.php?accion=leer" class="crud-card">
                <span class="crud-icon">📅</span>
                <h5>Días de la Semana</h5>
                <p>Catálogo de días para configurar disponibilidades de tutores.</p>
                <span class="badge-table">tabla: dia_semana</span>
            </a>
        </div>

        <!-- Estatus de Tutoría -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="../controllers/estatus_tutoria.php?accion=leer" class="crud-card">
                <span class="crud-icon">📋</span>
                <h5>Estatus de Tutoría</h5>
                <p>Estados del flujo de una tutoría: pendiente, confirmada, etc.</p>
                <span class="badge-table">tabla: estatus_tutoria</span>
            </a>
        </div>

        <!-- Tipos de Notificación -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="../controllers/tipo_notificacion.php?accion=leer" class="crud-card">
                <span class="crud-icon">🔔</span>
                <h5>Tipos de Notificación</h5>
                <p>Clasificación de notificaciones: tutoría, logro, chat, sistema.</p>
                <span class="badge-table">tabla: tipo_notificacion</span>
            </a>
        </div>

        <!-- Estado de Validación -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="../controllers/estado_validacion.php?accion=leer" class="crud-card">
                <span class="crud-icon">✅</span>
                <h5>Estados de Validación</h5>
                <p>Posibles estados de revisión: pendiente, aprobada, rechazada.</p>
                <span class="badge-table">tabla: estado_validacion</span>
            </a>
        </div>

        <!-- Mensajes de Contacto -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="../controllers/mensaje_contacto.php?accion=leer" class="crud-card">
                <span class="crud-icon">✉️</span>
                <h5>Mensajes de Contacto</h5>
                <p>Mensajes recibidos del formulario de contacto del sitio.</p>
                <span class="badge-table">tabla: mensaje_contacto</span>
            </a>
        </div>

        <!-- Recursos Educativos -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="../controllers/recurso_educativo.php?accion=leer" class="crud-card">
                <span class="crud-icon">📎</span>
                <h5>Recursos Educativos</h5>
                <p>Links a materiales de apoyo: PDFs, Drive, videos, etc.</p>
                <span class="badge-table">tabla: recurso_educativo</span>
            </a>
        </div>

        <!-- ===== REPORTES Y KPIS ===== -->
        <div class="col-12 mt-5">
            <h4 style="color: #00FF88; border-bottom: 2px solid #2a2a2a; padding-bottom: 0.5rem; margin-bottom: 1.5rem;">📊 Reportes y KPIs</h4>
        </div>

        <!-- Reporte PDF -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="../controllers/reporte_pdf.php" class="crud-card" style="border-color: #f44336;" target="_blank">
                <span class="crud-icon">📄</span>
                <h5>Reporte PDF</h5>
                <p>Descargar listado completo de tutorías en formato PDF.</p>
                <span class="badge-table">Librería: Dompdf</span>
            </a>
        </div>

        <!-- Reporte Excel -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="../controllers/reporte_excel.php" class="crud-card" style="border-color: #4CAF50;">
                <span class="crud-icon">📉</span>
                <h5>Reporte Excel</h5>
                <p>Exportar KPIs, Top Alumnos y métricas a un archivo .xlsx.</p>
                <span class="badge-table">Librería: PhpSpreadsheet</span>
            </a>
        </div>

    </div>

    <div class="footer-panel text-center">
        <p>OnLincesConnect &copy; 2026 · TecNM Celaya · Jesús Oswaldo Muñiz Martínez</p>
    </div>
</div>

</body>
</html>
