<?php
include('../../config/db.php');
include('../../includes/auth.php');

$sql = "
SELECT 
    t.nombre AS taller,
    COUNT(*) AS total
FROM tb_inscripcion i
JOIN tb_bloque_horario b ON i.bloqueID = b.idBloque
JOIN tb_taller t ON b.tallerID = t.idTaller
GROUP BY t.nombre
";

$result = $pdo->query($sql);

$data = [];

while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
    $data[] = [
        "name" => $row['taller'],
        "y" => (int)$row['total']
    ];
}

$json_data = json_encode($data, JSON_UNESCAPED_UNICODE);
?>

<!DOCTYPE HTML>
<html>
<head>
  <meta charset="utf-8">
  <title>📊 Inscripciones por Taller (Gráfico de Pastel)</title>
  <?php include('../../includes/head.php'); ?>
  <script src="https://code.highcharts.com/highcharts.js"></script>
  <script src="https://code.highcharts.com/modules/exporting.js"></script>
</head>


  <div class="container my-5">
    <h4>🎯 Distribución de Inscripciones por Taller</h4>
    <div id="container" style="min-width: 310px; height: 400px; max-width: 600px; margin: 0 auto"></div>
  </div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    Highcharts.chart('container', {
        chart: {
            type: 'pie'
        },
        title: {
            text: 'Proporción de Inscripciones por Taller'
        },
        tooltip: {
            pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
        accessibility: {
            point: {
                valueSuffix: '%'
            }
        },
        plotOptions: {
            pie: {
                allowPointSelect: true,
                cursor: 'pointer',
                dataLabels: {
                    enabled: true,
                    format: '<b>{point.name}</b>: {point.percentage:.1f} %'
                }
            }
        },
        series: [{
            name: 'Talleres',
            colorByPoint: true,
            data: <?= $json_data ?>
        }]
    });
});
</script>

