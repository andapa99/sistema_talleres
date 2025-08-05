<?php
include('../../config/db.php');
include('../../includes/auth.php');

// 1. Obtener meses con inscripciones y pagos
$sql = "
  SELECT 
    DATE_FORMAT(i.fechaInscripcion, '%Y-%m') AS mes,
    COUNT(DISTINCT i.idInscripcion) AS total_inscripciones,
    COALESCE(SUM(p.monto), 0) AS total_pagado
  FROM tb_inscripcion i
  LEFT JOIN tb_pago p ON p.inscripcionID = i.idInscripcion
  GROUP BY mes
  ORDER BY mes ASC
";

$stmt = $pdo->query($sql);

$meses = [];
$inscripciones = [];
$montos = [];

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
  $meses[] = $row['mes'];
  $inscripciones[] = (int) $row['total_inscripciones'];
  $montos[] = (float) $row['total_pagado'];
}

$mesesJSON = json_encode($meses);
$inscripcionesJSON = json_encode($inscripciones, JSON_NUMERIC_CHECK);
$montosJSON = json_encode($montos, JSON_NUMERIC_CHECK);
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>📊 Inscripciones y Pagos por Mes</title>
  <?php include('../../includes/head.php'); ?>
  <script src="https://code.highcharts.com/highcharts.js"></script>
</head>



  <div class="container my-5">
    <h4 class="mb-4">📈 Comparación mensual de Inscripciones y Pagos</h4>
    <div id="grafico" style="height: 500px;"></div>
  </div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    Highcharts.chart('grafico', {
        chart: {
            zoomType: 'xy'
        },
        title: {
            text: 'Inscripciones y Pagos por Mes'
        },
        xAxis: [{
            categories: <?= $mesesJSON ?>,
            crosshair: true
        }],
        yAxis: [{
            title: {
                text: 'Inscripciones'
            }
        }, {
            title: {
                text: 'Monto Pagado (S/)',
                style: { color: Highcharts.getOptions().colors[1] }
            },
            labels: {
                format: 'S/ {value}',
                style: { color: Highcharts.getOptions().colors[1] }
            },
            opposite: true
        }],
        tooltip: {
            shared: true,
            valueDecimals: 2,             // formato decimal
            valuePrefix: 'S/ '            // prefijo monetario
        },
        legend: {
            layout: 'horizontal',
            align: 'center',
            verticalAlign: 'bottom'
        },
        series: [{
            type: 'column',
            name: 'Inscripciones',
            data: <?= $inscripcionesJSON ?>,
            dataLabels: {
                enabled: true
            }
        }, {
            type: 'spline',
            name: 'Total Pagado',
            yAxis: 1,
            data: <?= $montosJSON ?>,
            tooltip: {
                valuePrefix: 'S/ '
            },
            dataLabels: {
                enabled: true,
                format: 'S/ {y:.2f}'
            }
        }]
    });
});
</script>

