<?php
// controllers/taller/TallerController.php
require_once __DIR__ . '/../../models/taller/TallerModel.php';
require_once __DIR__ . '/../../includes/auth.php';

class TallerController
{
    /**
     * Maneja GET vs POST de la vista crear.php
     * Devuelve [$errors, $data]
     */
    public static function handleCrear(): array
    {
        // 1. Cargar lista de profesores para el select
        $profesores = TallerModel::getProfesoresActivos();

        // 2. Datos iniciales vacíos (para "sticky form")
        $data = [
            'nombre'      => '',
            'descripcion' => '',
            'duracion'    => '',
            'profesorID'  => '',
        ];
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // 3. Recoger y sanear
            $data['nombre']      = trim($_POST['nombre']      ?? '');
            $data['descripcion'] = trim($_POST['descripcion'] ?? '');
            $data['duracion']    = intval($_POST['duracion'] ?? 0);
            $data['profesorID']  = intval($_POST['profesorID'] ?? 0);
            $data['nombre'] = mb_strtoupper($data['nombre'], 'UTF-8');
            // 4. Validaciones
            if (strlen($data['nombre']) < 3 || strlen($data['nombre']) > 100
                || !preg_match('/^[A-Za-zÁÉÍÓÚÑáéíóúñ0-9 ]+$/u', $data['nombre'])) {
                $errors[] = "El nombre debe tener 3–100 caracteres válidos.";
            }

            if (empty($data['descripcion']) || strlen($data['descripcion']) > 500) {
                $errors[] = "La descripción es obligatoria (máx. 500 caracteres).";
            }

            if ($data['duracion'] < 1 || $data['duracion'] > 60) {
                $errors[] = "La duración debe estar entre 1 y 60 meses.";
            }

            if ($data['profesorID'] <= 0) {
                $errors[] = "Debes seleccionar un profesor válido.";
            }

            // 5. Si todo OK, crear y redirigir
            if (empty($errors)) {
                if (TallerModel::crearTaller(
                    $data['nombre'],
                    $data['descripcion'],
                    $data['duracion'],
                    $data['profesorID']
                )) {
                    $_SESSION['mensaje'] = 'Taller registrado con éxito';
                    $_SESSION['icono']   = 'success';
                    header('Location: index.php');
                    exit;
                }
                $errors[] = "Error al guardar en la base de datos.";
            }
        }

        return [$errors, $data, $profesores];
    }
}
