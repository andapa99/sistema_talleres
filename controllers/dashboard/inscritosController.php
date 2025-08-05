<?php
require_once(__DIR__ . '/../../models/dashboard/dashboardModel.php');

if (isset($_GET['anio'])) {
    $anio = intval($_GET['anio']);
    $datos = DashboardModel::inscritosPorTallerPorAnio($anio);

    // Convertimos a formato para el gráfico
    $labels = array_column($datos, 'taller');
    $data = array_column($datos, 'total_inscritos');

    header('Content-Type: application/json');
    echo json_encode([
        'labels' => $labels,
        'data' => array_map('intval', $data)
    ]);
}
 