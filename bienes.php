<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}
require_once 'conexion.php';

$mensaje = '';
$error = '';
$estadosPermitidos = ['BUENO', 'MALO', 'REGULAR', 'EXCELENTE'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cod = strtoupper(trim($_POST['cod_bien'] ?? ''));
    $nom = mb_strtoupper(trim($_POST['nom_bien'] ?? ''), 'UTF-8');
    $ubi = mb_strtoupper(trim($_POST['ubi_bien'] ?? ''), 'UTF-8');
    $est = strtoupper(trim($_POST['est_bien'] ?? ''));
    $usu = trim($_POST['usu_bien'] ?? '');
    $pro = trim($_POST['pro_bien'] ?? '');

    if ($cod === '' || $nom === '' || $ubi === '' || $usu === '' || $pro === '') {
        $error = "Todos los campos obligatorios deben completarse.";
    } elseif (mb_strlen($cod, 'UTF-8') > 15 || mb_strlen($usu, 'UTF-8') > 15 || mb_strlen($pro, 'UTF-8') > 15) {
        $error = "Código, usuario y propietario no pueden superar 15 caracteres.";
    } elseif (!in_array($est, $estadosPermitidos, true)) {
        $error = "Estado no válido. Use BUENO, MALO, REGULAR o EXCELENTE.";
    } else {
        try {
            $sql = "INSERT INTO tbl_bienes
                        (cod_bien, nom_bien, ubi_bien, est_bien, usu_bien, pro_bien)
                    VALUES
                        (:cod, :nom, :ubi, :est, :usu, :pro)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':cod' => $cod,
                ':nom' => $nom,
                ':ubi' => $ubi,
                ':est' => $est,
                ':usu' => $usu,
                ':pro' => $pro,
            ]);
            $mensaje = "Bien registrado correctamente.";
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error = "Error de duplicado o clave foránea: verifica que cod_bien no exista y que el propietario exista.";
            } else {
                $error = "Error al guardar bien: " . htmlspecialchars($e->getMessage());
            }
        }
    }
}

$sqlBienes = "SELECT b.*, p.ape_propietario, p.nom_propietario
              FROM tbl_bienes b
              LEFT JOIN tbl_propietario_educacion p
                ON b.pro_bien = p.ced_propietario
              ORDER BY b.id_bien DESC";
$bienes = $pdo->query($sqlBienes)->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienes — Inventario Educación</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<div class="container">
    <header class="topbar">
        <div>
            <h1>Inventario Educación</h1>
            <p>Registro y consulta de bienes</p>
        </div>
        <nav class="nav-links">
            <a href="dashboard.php" class="btn-back">← Dashboard</a>
            <a href="propietarios.php">Propietarios</a>
            <a href="bienes.php" class="active">Bienes</a>
        </nav>
    </header>

    <?php if ($mensaje): ?>
        <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <section class="card">
        <h2>Registrar Bien</h2>
        <form method="POST" action="">
            <div class="form-grid">
                <div class="field">
                    <label for="cod_bien">Código del bien (máx. 15) *</label>
                    <input id="cod_bien" type="text" name="cod_bien" maxlength="15" required>
                </div>
                <div class="field">
                    <label for="nom_bien">Nombre del bien (MAYÚSCULAS, máx. 240) *</label>
                    <input id="nom_bien" type="text" name="nom_bien" maxlength="240" required>
                </div>
                <div class="field">
                    <label for="ubi_bien">Ubicación (máx. 100) *</label>
                    <input id="ubi_bien" type="text" name="ubi_bien" maxlength="100" required>
                </div>
                <div class="field">
                    <label for="est_bien">Estado del bien *</label>
                    <select id="est_bien" name="est_bien" required>
                        <option value="BUENO">BUENO</option>
                        <option value="MALO">MALO</option>
                        <option value="REGULAR">REGULAR</option>
                        <option value="EXCELENTE">EXCELENTE</option>
                    </select>
                </div>
                <div class="field">
                    <label for="usu_bien">Quien registra (máx. 15) *</label>
                    <input id="usu_bien" type="text" name="usu_bien" maxlength="15" required>
                </div>
                <div class="field">
                    <label for="pro_bien">Asignado a / Propietario (máx. 15) *</label>
                    <input id="pro_bien" type="text" name="pro_bien" maxlength="15" required>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn">Guardar Bien</button>
            </div>
        </form>
    </section>

    <section class="card">
        <h2>Listado de Bienes (<?= count($bienes) ?>)</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Ubicación</th>
                        <th>Estado</th>
                        <th>Registra</th>
                        <th>Asignado</th>
                        <th>Propietario</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bienes)): ?>
                        <tr>
                            <td colspan="8" class="empty-msg">No hay bienes registrados todavía.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($bienes as $b): ?>
                            <?php
                            $estadoLower = strtolower($b['est_bien'] ?? '');
                            $badgeClass = match ($estadoLower) {
                                'excelente' => 'badge-excelente',
                                'bueno'     => 'badge-bueno',
                                'regular'   => 'badge-regular',
                                'malo'      => 'badge-malo',
                                default     => 'badge-bueno',
                            };
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($b['id_bien']) ?></td>
                                <td><strong><?= htmlspecialchars($b['cod_bien']) ?></strong></td>
                                <td><?= htmlspecialchars($b['nom_bien']) ?></td>
                                <td><?= htmlspecialchars($b['ubi_bien']) ?></td>
                                <td><span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($b['est_bien']) ?></span></td>
                                <td><?= htmlspecialchars($b['usu_bien']) ?></td>
                                <td><?= htmlspecialchars($b['pro_bien']) ?></td>
                                <td>
                                    <?php
                                    if (!empty($b['ape_propietario']) || !empty($b['nom_propietario'])) {
                                        echo htmlspecialchars(trim($b['ape_propietario'] . ' ' . $b['nom_propietario']));
                                    } else {
                                        echo '—';
                                    }
                                    ?>
                                </td>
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