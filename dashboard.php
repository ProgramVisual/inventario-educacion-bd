<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}
require_once 'conexion.php';

// Contadores rápidos para el resumen
$totalTrabajadores = $pdo->query("SELECT COUNT(*) FROM tbl_propietario_educacion")->fetchColumn();
$totalBienes = $pdo->query("SELECT COUNT(*) FROM tbl_bienes")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - GestiónPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f5f9;
        }
        .sidebar {
            background-color: #1e293b;
            min-height: 100vh;
            color: #cbd5e1;
        }
        .sidebar .nav-link {
            color: #cbd5e1;
            border-radius: 0.5rem;
            margin-bottom: 0.35rem;
            padding: 0.65rem 1rem;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: #2563eb;
            color: #fff;
        }
        .action-btn-card {
            border: 2px solid transparent;
            border-radius: 1rem;
            transition: all 0.25s ease;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2.25rem 1.5rem;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .action-btn-card:hover {
            transform: translateY(-4px);
            border-color: #2563eb;
            box-shadow: 0 12px 24px rgba(37, 99, 235, 0.15);
        }
        .action-btn-card.inventario:hover {
            border-color: #f97316;
            box-shadow: 0 12px 24px rgba(249, 115, 22, 0.15);
        }
        .icon-circle {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Menú Lateral Responsivo -->
        <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse p-3" id="sidebarMenu">
            <div class="d-flex align-items-center gap-2 text-white mb-4 px-2">
                <i class="bi bi-grid-1x2-fill fs-4 text-primary"></i>
                <span class="fs-5 fw-bold">GestiónPro</span>
            </div>
            <p class="text-uppercase small fw-bold text-secondary px-2 mb-2">Menú Principal</p>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="dashboard.php">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="propietarios.php" onmouseenter="mostrarToast('toastTrabajadores')">
                        <i class="bi bi-people-fill me-2"></i> Registro de Trabajadores
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="bienes.php" onmouseenter="mostrarToast('toastInventario')">
                        <i class="bi bi-box-seam-fill me-2"></i> Inventario
                    </a>
                </li>
                <li class="nav-item mt-4 pt-3 border-top border-secondary">
                    <a class="nav-link text-danger" href="logout.php">
                        <i class="bi bi-box-arrow-left me-2"></i> Cerrar Sesión
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Contenido Principal -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <!-- Barra superior -->
            <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom bg-white p-3 rounded-3 shadow-sm">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-secondary d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
                        <i class="bi bi-list"></i>
                    </button>
                    <div>
                        <h2 class="h4 fw-bold mb-0">Dashboard</h2>
                        <small class="text-muted">Bienvenido, ¿qué deseas gestionar hoy?</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-primary rounded-pill px-3 py-2">
                        <i class="bi bi-person-circle me-1"></i> <?= htmlspecialchars($_SESSION['nombre']) ?>
                    </span>
                </div>
            </div>

            <!-- Dos opciones principales: solo botones con íconos + trigger de Toast -->
            <div class="row g-4 mb-4">
                <div class="col-12 col-md-6">
                    <a href="propietarios.php" class="action-btn-card text-dark" onmouseenter="mostrarToast('toastTrabajadores')" onfocus="mostrarToast('toastTrabajadores')">
                        <div class="icon-circle bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h4 class="fw-bold mb-1">Registro de Trabajadores</h4>
                        <span class="badge bg-primary-subtle text-primary mt-2">
                            <i class="bi bi-info-circle me-1"></i> Pasa el cursor para ver qué hace
                        </span>
                    </a>
                </div>

                <div class="col-12 col-md-6">
                    <a href="bienes.php" class="action-btn-card inventario text-dark" onmouseenter="mostrarToast('toastInventario')" onfocus="mostrarToast('toastInventario')">
                        <div class="icon-circle bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-box-seam-fill"></i>
                        </div>
                        <h4 class="fw-bold mb-1">Inventario</h4>
                        <span class="badge bg-warning-subtle text-warning-emphasis mt-2">
                            <i class="bi bi-info-circle me-1"></i> Pasa el cursor para ver qué hace
                        </span>
                    </a>
                </div>
            </div>

            <!-- Resumen del sistema -->
            <div class="row g-3">
                <div class="col-12 col-sm-6">
                    <div class="card border-0 shadow-sm rounded-3 p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary text-white rounded-3 p-3">
                                <i class="bi bi-person-badge fs-4"></i>
                            </div>
                            <div>
                                <div class="text-muted small">Trabajadores / Propietarios Registrados</div>
                                <div class="fs-3 fw-bold"><?= $totalTrabajadores ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="card border-0 shadow-sm rounded-3 p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-success text-white rounded-3 p-3">
                                <i class="bi bi-pc-display fs-4"></i>
                            </div>
                            <div>
                                <div class="text-muted small">Bienes en Inventario</div>
                                <div class="fs-3 fw-bold"><?= $totalBienes ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Contenedor de Toasts Informativos -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <!-- Toast 1: Registro de Trabajadores -->
    <div id="toastTrabajadores" class="toast border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4500">
        <div class="toast-header bg-primary text-white">
            <i class="bi bi-info-circle-fill me-2"></i>
            <strong class="me-auto">Registro de Trabajadores</strong>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body bg-white">
            Aquí puedes registrar, consultar y gestionar los datos de los trabajadores o propietarios asignados.
        </div>
    </div>

    <!-- Toast 2: Inventario -->
    <div id="toastInventario" class="toast border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4500">
        <div class="toast-header bg-warning text-dark">
            <i class="bi bi-info-circle-fill me-2"></i>
            <strong class="me-auto">Inventario</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body bg-white">
            Aquí puedes ver, agregar y controlar los bienes y equipos institucionales asignados a cada trabajador.
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function mostrarToast(idToast) {
    // Oculta cualquier otro toast abierto antes de mostrar el actual
    document.querySelectorAll('.toast').forEach(el => {
        if (el.id !== idToast) {
            const instance = bootstrap.Toast.getInstance(el);
            if (instance) instance.hide();
        }
    });
    const toastEl = document.getElementById(idToast);
    const toast = bootstrap.Toast.getOrCreateInstance(toastEl);
    toast.show();
}
</script>
</body>
</html>