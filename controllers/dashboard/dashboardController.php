<?php
require_once(__DIR__ . '/../../models/dashboard/dashboardModel.php');

class DashboardController {
    public static function obtenerResumen() {
        return [
            'inscritos' => DashboardModel::inscritosPorTallerActual(),
            'pagos'     => DashboardModel::pagosPorMes()
        ];
    }
}