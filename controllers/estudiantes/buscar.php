<?php
require_once(__DIR__ . '/estudianteController.php');
header('Content-Type: application/json; charset=utf-8');

$dni = $_GET['dni'] ?? '';
if (!preg_match('/^\d{8}$/', $dni)) {
    echo json_encode(['encontrado' => false]);
    exit;
}

$alumno = EstudianteController::buscarPorDni($dni);
if ($alumno) {
    echo json_encode([
        'encontrado'   => true,
        'idEstudiante' => $alumno['idEstudiante'],
        'nombre'       => $alumno['nombre'],
        'apellido'     => $alumno['apellido'],
        'dni'          => $alumno['dni']
    ]);
} else {
    echo json_encode(['encontrado' => false]);
}
