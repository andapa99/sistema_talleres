<?php
include '../../public/pdf/vendor/autoload.php';
include('../../config/db.php');
include('../../includes/auth.php');

$inscripcionID = $_GET['id'] ?? null;

if (!$inscripcionID) {
    die("ID de inscripción no válido.");
}

// Obtener datos del estudiante, taller y pagos
$stmt = $pdo->prepare("
SELECT e.nombre, e.apellido, e.dni, t.nombre AS taller, tf.fechaTermino
FROM tb_inscripcion i
JOIN tb_estudiante e ON i.estudianteID = e.idEstudiante
JOIN tb_bloque_horario b ON i.bloqueID = b.idBloque
JOIN tb_taller t ON b.tallerID = t.idTaller
JOIN tb_tarifa tf ON tf.tallerID = t.idTaller
WHERE i.idInscripcion = ? AND i.estadoInscripcion = 'APROBADO'
");
$stmt->execute([$inscripcionID]);
$datos = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$datos) {
    die("Certificado no disponible. Verifique si el estudiante ha aprobado.");
}

// Verificar pagos completos (matrícula y pensiones)
$pagos = $pdo->prepare("SELECT conceptoPago FROM tb_pago WHERE inscripcionID = ?");
$pagos->execute([$inscripcionID]);
$conceptosPagados = $pagos->fetchAll(PDO::FETCH_COLUMN);

if (!in_array("MATRICULA", $conceptosPagados) || !in_array("PENSION", $conceptosPagados)) {
    die("El estudiante aún no ha completado todos los pagos.");
}
