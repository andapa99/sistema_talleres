<?php
require_once __DIR__ . '/../../models/taller/modelEditar.php';
require_once __DIR__ . '/../../models/profesor/ProfesorModel.php';
// require_once __DIR__ . '/../../includes/auth.php';

class ControllerEditar
{
    /**
     * Carga $taller, $profesores y $errors para la vista de editar.
     */
    public static function edit(): void
    {
        // declarar globals para que la vista las “vea”
        global $taller, $profesores, $errors;

        // 1) ID
        $id = intval($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('Location: index.php'); exit;
        }

        // 2) Cargo datos
        $taller     = ModelEditar::buscarPorID($id);
        $profesores = ProfesorModel::allActive();  // <— CORRECCIÓN: allActive, no allAcitve
        if (!$taller) {
            $_SESSION['mensaje'] = 'Taller no encontrado';
            $_SESSION['icono']   = 'error';
            header('Location: index.php'); exit;
        }

        // 3) Si viene POST, valido y actualizo
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre'      => strtoupper(trim($_POST['nombre']      ?? '')),
                'descripcion' => trim($_POST['descripcion'] ?? ''),
                'duracion'    => intval($_POST['duracion']   ?? 0),
                'profesorID'  => intval($_POST['profesorID'] ?? 0),
            ];

            if (strlen($data['nombre']) < 3) {
                $errors[] = 'El nombre debe tener al menos 3 caracteres.';
            }
            if ($data['duracion'] < 1) {
                $errors[] = 'La duración debe ser al menos 1 mes.';
            }
            if ($data['profesorID'] <= 0) {
                $errors[] = 'Debes seleccionar un profesor.';
            }

            if (empty($errors)) {
                $ok = ModelEditar::actualizar($id, $data);
                if ($ok) {
                    $_SESSION['mensaje'] = 'Taller actualizado exitosamente';
                    $_SESSION['icono']   = 'success';
                    header('Location: index.php'); exit;
                }
                $errors[] = 'Error al actualizar la base de datos.';
            }

            // Para que el formulario muestre lo que el usuario reingresó
            $taller = array_merge($taller, $data);
        }
        // Al salir, la vista encontrará $taller, $profesores y $errors
    }
}
