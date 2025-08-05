<?php
include('../../../config/db.php');

$tallerID = $_GET['tallerID'] ?? '';
$turno = $_GET['turno'] ?? '';
$idEstudiante = $_GET['idEstudiante'] ?? '';

if (!$tallerID || !$turno || !$idEstudiante) {
    http_response_code(400);
    echo json_encode(['error' => 'Parámetros incompletos']);
    exit;
}

// Verifica si el estudiante ya está inscrito en otro bloque del mismo turno
$stmtConflicto = $pdo->prepare("
    SELECT COUNT(*) FROM tb_inscripcion i
    JOIN tb_bloque_horario b ON i.bloqueID = b.idBloque
    WHERE i.estudianteID = ? AND b.turno = ?
");
$stmtConflicto->execute([$idEstudiante, $turno]);
$conflictoTurno = $stmtConflicto->fetchColumn();

if ($conflictoTurno > 0) {
    echo json_encode(['error' => 'Este estudiante ya está inscrito en otro taller en el mismo turno.']);
    exit;
}

// Obtener bloques del taller y turno actual
$stmt = $pdo->prepare("
    SELECT b.idBloque, b.aula, b.turno
    FROM tb_bloque_horario b
    WHERE b.tallerID = ? AND b.turno = ?
");
$stmt->execute([$tallerID, $turno]);
$bloques = $stmt->fetchAll(PDO::FETCH_ASSOC);

$fechaHoy = date('Y-m-d');
$resultado = [];

foreach ($bloques as $bloque) {
    $bloqueID = $bloque['idBloque'];

    // Verifica tarifa activa
    $stmtTarifa = $pdo->prepare("
        SELECT COUNT(*) FROM tb_tarifa 
        WHERE bloqueID = ? AND fechaInicio <= ? AND fechaTermino >= ?
    ");
    $stmtTarifa->execute([$bloqueID, $fechaHoy, $fechaHoy]);
    $tarifaActiva = $stmtTarifa->fetchColumn();
    if ($tarifaActiva == 0) continue;

    // Verifica si el estudiante ya está inscrito en ese mismo bloque (redundante por seguridad)
    $stmtInscrito = $pdo->prepare("
        SELECT COUNT(*) FROM tb_inscripcion 
        WHERE estudianteID = ? AND bloqueID = ?
    ");
    $stmtInscrito->execute([$idEstudiante, $bloqueID]);
    $yaInscrito = $stmtInscrito->fetchColumn();
    if ($yaInscrito > 0) continue;

    // Obtener días del bloque
    $stmtDias = $pdo->prepare("
        SELECT dia, horaInicio, horaFin 
        FROM tb_dias_bloque 
        WHERE bloqueID = ? 
        ORDER BY FIELD(dia, 'Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo')
    ");
    $stmtDias->execute([$bloqueID]);
    $dias = $stmtDias->fetchAll(PDO::FETCH_ASSOC);

    $diasTexto = array_map(function ($d) {
        return "{$d['dia']} {$d['horaInicio']}-{$d['horaFin']}";
    }, $dias);

    $resultado[] = [
        'idBloque' => $bloqueID,
        'turno' => $bloque['turno'],
        'aula' => $bloque['aula'],
        'dias' => implode(', ', $diasTexto)
    ];
}

header('Content-Type: application/json');
echo json_encode($resultado);
