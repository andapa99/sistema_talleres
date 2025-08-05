<?php
include '../../config/db.php';
$idRecibo = $_GET['idRecibo'] ?? null;
if (!$idRecibo) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pago Registrado</title>
    <script>
        function abrirRecibo() {
            // Intenta abrir el recibo en nueva ventana
            window.open('recibo_pago.php?idRecibo=<?= $idRecibo ?>', '_blank');
        }
        // Ya NO hay redirección automática
        window.onload = abrirRecibo;
    </script>
    <style>
        body { font-family: Arial; text-align: center; margin-top: 50px; }
    </style>
</head>
<body>
    <h2>✅ Pago registrado correctamente</h2>
    <p>El recibo se abrirá en una nueva ventana.<br>En caso de que no se abra, haz clic en el siguiente botón:</p>
    <a href="reciboPago.php?idRecibo=<?= $idRecibo ?>" target="_blank" style="padding:12px 24px; font-size:17px; background:#1a237e; color:white; border-radius:7px; text-decoration:none; display:inline-block; margin:15px 0;">Abrir Recibo PDF</a>
    <br>
    <a href="<?= APP_URL ?>/views/inscripcion/index.php" style="padding:7px 17px; font-size:15px; background:#dadada; color:#222; border-radius:5px; text-decoration:none; display:inline-block;">Volver al inicio</a>
</body>
</html>
