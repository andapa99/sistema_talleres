<?php
require_once(__DIR__ . '/../../models/estudiantes/EstudianteModel.php');
// controllers/estudiantes/estudianteController.php
class EstudianteController {
    public static function listar() {
        return EstudianteModel::obtenerTodos();
    }

    public static function buscarPorDni($dni) {
        return EstudianteModel::buscarPorDni($dni);
    }

    public static function registrar($data, $archivo) {
        return EstudianteModel::registrar($data, $archivo);
    }

    public static function obtenerTalleresInscritos($idEstudiante) {
        return EstudianteModel::talleresPorEstudiante($idEstudiante);
    }
}
