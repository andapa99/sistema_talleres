<?php
include('../../config/db.php');
$resultado = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = strtoupper(trim($_POST['codigo_validacion'] ?? ''));
    if ($codigo) {
        // Busca por el código
        $stmt = $pdo->prepare("SELECT c.*, e.dni, e.nombre, e.apellido, t.nombre AS taller
            FROM tb_certificado c
            JOIN tb_inscripcion i ON c.inscripcionID = i.idInscripcion
            JOIN tb_estudiante e ON i.estudianteID = e.idEstudiante
            JOIN tb_bloque_horario b ON i.bloqueID = b.idBloque
            JOIN tb_taller t ON b.tallerID = t.idTaller
            WHERE c.codigo_verificacion = ?");
        $stmt->execute([$codigo]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Validar Certificado</title>
    <link rel="stylesheet" href="../../public/css/adminlte.min.css">
    <link rel="stylesheet" href="../../public/plugins/fontawesome-free/css/all.min.css">
    <style>
        .validado { color: #1AAB21; font-weight: bold; }
        .no-validado { color: #C81E1E; font-weight: bold; }
    </style>
</head>
<body class="hold-transition layout-top-nav">
<div class="wrapper">
    <div class="content-wrapper">
        <div class="content-header text-center">
            <h2>Verificación de Certificado</h2>
            <p>Ingrese el código que figura en el certificado</p>
        </div>
        <div class="content">
            <div class="container">
                <div class="card mx-auto shadow" style="max-width:430px;">
                    <div class="card-body">
                        <form method="post">
                            <div class="input-group mb-3">
                                <input type="text" name="codigo_validacion" class="form-control text-uppercase"
                                       placeholder="Código de validación" maxlength="20" autofocus required>
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-primary">Validar</button>
                                </div>
                            </div>
                        </form>
                        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
                            <?php if ($resultado): ?>
                                <div class="alert alert-success text-center validado">
                                    <i class="fas fa-check-circle"></i>
                                    <br>Certificado VÁLIDO<br>
                                    <small>Otorgado a:</small>
                                    <br>
                                    <b><?= htmlspecialchars($resultado['nombre']) ?> <?= htmlspecialchars($resultado['apellido']) ?></b>
                                    <br>DNI: <b><?= htmlspecialchars($resultado['dni']) ?></b>
                                    <br>Taller: <b><?= htmlspecialchars($resultado['taller']) ?></b>
                                    <br>Fecha: <b><?= date('d/m/Y', strtotime($resultado['fecha_emision'])) ?></b>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-danger text-center no-validado">
                                    <i class="fas fa-times-circle"></i><br>
                                    Código inválido. No se encontró un certificado asociado.
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
