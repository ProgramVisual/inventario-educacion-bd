<?php
session_start();
require_once 'conexion.php';

if (isset($_SESSION['usuario'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = trim($_POST['usuario'] ?? '');
    $pass = trim($_POST['password'] ?? '');

    // Consulta a tbl_usuarios (si creaste la tabla)
    $stmt = $pdo->prepare("SELECT * FROM tbl_usuarios WHERE usuario = :u LIMIT 1");
    $stmt->execute([':u' => $user]);
    $row = $stmt->fetch();

    if ($row && $pass === $row['password']) {
        $_SESSION['usuario'] = $row['usuario'];
        $_SESSION['nombre'] = $row['nombre_completo'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Inventario Educación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #172554 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            max-width: 410px;
            width: 100%;
            border-radius: 1.25rem;
            border: none;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.35);
        }
        .brand-title {
            color: #1e3a8a;
            font-weight: 800;
            letter-spacing: 0.5px;
        }
        .badge-label {
            background-color: #1e3a8a;
            color: #fff;
            font-size: 0.75rem;
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            display: inline-block;
            margin-bottom: 0.35rem;
        }
        .btn-login {
            background-color: #1e3a8a;
            border: none;
            border-radius: 2rem;
            padding: 0.65rem;
            font-weight: 600;
        }
        .btn-login:hover {
            background-color: #172554;
        }
    </style>
</head>
<body class="p-3">

<div class="card login-card p-4 p-md-5 bg-white">
    <div class="text-center mb-4">
        <div class="d-inline-flex align-items-center justify-content-center gap-2 mb-2">
            <i class="bi bi-shield-lock-fill fs-1 text-primary"></i>
            <span class="fs-3 brand-title">GESTION<span class="fw-normal text-secondary">PRO</span></span>
        </div>
        <h4 class="fw-bold mb-1">Iniciar sesión</h4>
        <p class="text-muted small">Accede al sistema de inventario educativo</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger py-2 small text-center">
            <i class="bi bi-exclamation-circle me-1"></i> <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3 text-center">
            <span class="badge-label">Usuario</span>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-secondary"></i></span>
                <input type="text" name="usuario" class="form-control bg-light border-start-0" placeholder="Ingresa tu usuario" required>
            </div>
        </div>

        <div class="mb-4 text-center">
            <span class="badge-label">Contraseña</span>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-secondary"></i></span>
                <input type="password" id="passwordInput" name="password" class="form-control bg-light border-start-0 border-end-0" placeholder="••••••••" required>
                <button class="btn btn-light border border-start-0" type="button" onclick="togglePassword()">
                    <i class="bi bi-eye" id="eyeIcon"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-login w-100 text-white shadow-sm">
            <i class="bi bi-box-arrow-in-right me-2"></i> Entrar
        </button>
    </form>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('passwordInput');
    const icon = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
</script>
</body>
</html>