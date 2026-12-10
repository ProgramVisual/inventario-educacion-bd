<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}
require_once 'conexion.php';

$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ced = trim($_POST['ced_propietario'] ?? '');
    $ape = mb_strtoupper(trim($_POST['ape_propietario'] ?? ''), 'UTF-8');
    $nom = mb_strtoupper(trim($_POST['nom_propietario'] ?? ''), 'UTF-8');
    $car = mb_strtoupper(trim($_POST['car_propietario'] ?? ''), 'UTF-8');
    $tel = trim($_POST['tel_propietario'] ?? '');

    if (!preg_match('/^\d{10}$/', $ced)) {
        $error = "La cédula debe tener exactamente 10 dígitos numéricos.";
    } elseif ($ape === '' || $nom === '') {
        $error = "Apellidos y nombres son obligatorios.";
    } else {
        try {
            $sql = "INSERT INTO tbl_propietario_educacion
                        (ced_propietario, ape_propietario, nom_propietario, car_propietario, tel_propietario)
                    VALUES
                        (:ced, :ape, :nom, :car, :tel)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':ced' => $ced,
                ':ape' => $ape,
                ':nom' => $nom,
                ':car' => $car !== '' ? $car : null,
                ':tel' => $tel !== '' ? $tel : null,
            ]);
            $mensaje = "Propietario registrado correctamente.";
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error = "Ya existe un propietario registrado con esa cédula.";
            } else {
                $error = "Error al guardar: " . htmlspecialchars($e->getMessage());
            }
        }
    }
}

$propietarios = $pdo->query("SELECT * FROM tbl_propietario_educacion ORDER BY id_propietario DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Propietarios — Inventario Educación</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<div class="container">
    <header class="topbar">
        <div>
            <h1>Inventario Educación</h1>
            <p>Gestión de propietarios asignados</p>
        </div>
        <nav class="nav-links">
            <a href="dashboard.php" class="btn-back">← Dashboard</a>
            <a href="propietarios.php" class="active">Propietarios</a>
            <a href="bienes.php">Bienes</a>
        </nav>
    </header>

    <?php if ($mensaje): ?>
        <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <section class="card">
        <h2>Registrar Propietario</h2>
        <form method="POST" action="">
            <div class="form-grid">
                <div class="field">
                    <label for="ced_propietario">Cédula (10 dígitos) *</label>
                    <input id="ced_propietario" type="text" name="ced_propietario" maxlength="10" required>
                </div>
                <div class="field">
                    <label for="ape_propietario">Apellidos *</label>
                    <input id="ape_propietario" type="text" name="ape_propietario" maxlength="100" required>
                </div>
                <div class="field">
                    <label for="nom_propietario">Nombres *</label>
                    <input id="nom_propietario" type="text" name="nom_propietario" maxlength="100" required>
                </div>
                <div class="field">
                    <label for="car_propietario">Cargo</label>
                    <input id="car_propietario" type="text" name="car_propietario" maxlength="100">
                </div>
                <div class="field">
                    <label for="tel_propietario">Teléfono</label>
                    <input id="tel_propietario" type="text" name="tel_propietario" maxlength="20">
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn">Guardar Propietario</button>
            </div>
        </form>
    </section>

    <section class="card">
        <h2>Listado de Propietarios (<?= count($propietarios) ?>)</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cédula</th>
                        <th>Apellidos</th>
                        <th>Nombres</th>
                        <th>Cargo</th>
                        <th>Teléfono</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($propietarios)): ?>
                        <tr>
                            <td colspan="6" class="empty-msg">No hay propietarios registrados todavía.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($propietarios as $p): ?>
                            <tr>
                                <td><?= htmlspecialchars($p['id_propietario']) ?></td>
                                <td><?= htmlspecialchars($p['ced_propietario']) ?></td>
                                <td><?= htmlspecialchars($p['ape_propietario']) ?></td>
                                <td><?= htmlspecialchars($p['nom_propietario']) ?></td>
                                <td><?= htmlspecialchars($p['car_propietario'] ?? '—') ?></td>
                                <td><?= htmlspecialchars($p['tel_propietario'] ?? '—') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
</body>
</html>