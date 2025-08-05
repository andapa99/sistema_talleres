<!-- controllers/inscripciones/InscripcionController.php -->
<?php
require_once(__DIR__ . '/../../models/inscripciones/InscripcionModel.php');

class InscripcionController {
    public static function listar() {
        return InscripcionModel::obtenerTodas();
    }

    public static function verDetalle($id) {
        return InscripcionModel::obtenerPorID($id);
    }

    public static function cambiarEstado($id, $estado) {
        return InscripcionModel::actualizarEstado($id, $estado);
    }
}
