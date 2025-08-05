<?php
require_once(__DIR__ . '/../../models/pagos/crearPagoModel.php');

class MostrarPagoController {
    public static function obtenerDatos($inscripcionID) {
        return crearPagoModel::obtenerDatosInscripcion($inscripcionID);
    }
}
