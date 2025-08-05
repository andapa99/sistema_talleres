<?php
require_once __DIR__ . '/../../models/profesor/ProfesorModel.php';
require_once __DIR__ . '/../../includes/auth.php';

class ProfesorController
{
  public static function handleCrear(): array
  {
    $errors = [];
    $data = [
      'nombre' => $_POST['nombreprof'] ?? '',
      'apellido' => $_POST['apellidoprof'] ?? '',
      'dni' => $_POST['dni'] ?? '',
      'direccion' => $_POST['direccion'] ?? '',
      'telefono' => $_POST['telefono'] ?? '',
      'estado' => 'ACTIVO',
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      // Validaciones
      if (strlen(trim($data['nombre'])) < 2) {
        $errors[] = "El nombre debe tener al menos 2 caracteres.";
      }
      if (strlen(trim($data['apellido'])) < 2) {
        $errors[] = "El apellido debe tener al menos 2 caracteres.";
      }
      if (!preg_match('/^\d{6,15}$/', $data['telefono'])) {
        $errors[] = "El teléfono debe ser numérico y tener entre 6 y 15 dígitos.";
      }
      if (!preg_match('/^\d{8,12}$/', $data['dni'])) {
        $errors[] = "El DNI debe tener entre 8 y 12 dígitos.";
      }
      // DNI único
      if (empty($errors) && ProfesorModel::existsByDni($data['dni'])) {
        $errors[] = "Ya existe un profesor con ese DNI.";
      }

      if (empty($errors)) {
        $data['nombre'] = mb_strtoupper(trim($data['nombre']), 'UTF-8');
        $data['apellido'] = mb_strtoupper(trim($data['apellido']), 'UTF-8');

        if (ProfesorModel::create($data)) {
          $_SESSION['mensaje'] = 'Profesor registrado con éxito';
          $_SESSION['icono'] = 'success';
          header("Location: index.php");
          exit;
        } else {
          $errors[] = "Error al guardar en la base de datos.";
        }
      }
    }

    return ['errors' => $errors, 'data' => $data];
  }
}
