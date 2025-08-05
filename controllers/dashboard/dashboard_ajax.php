<?php
require_once(__DIR__ . '/../../models/dashboard/dashboardModel.php');

if (isset($_GET['anio'])) {
    $anio = intval($_GET['anio']);
    $datos = DashboardModel::inscritosPorTallerPorAnio($anio);
    header('Content-Type: application/json');
    echo json_encode($datos);
}
