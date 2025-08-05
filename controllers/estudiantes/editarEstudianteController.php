<!-- controllers/estudiantes/editarEstudianteController.php -->
<?php
require_once(__DIR__ . '/../../models/estudiantes/editarEstudianteModel.php');

class EditarEstudianteController {
    public static function obtenerEstudiante($id) {
        return EditarEstudianteModel::buscarPorID($id);
    }

    public static function actualizarEstudiante($id, $data, $file) {
        return EditarEstudianteModel::actualizar($id, $data, $file);
    }
}
