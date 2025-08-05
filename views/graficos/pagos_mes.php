<?php
include('../../config/db.php');
include('../../includes/auth.php');

// Obtener pagos agrupados por mes
$sql = "
SELECT 
  DATE_FORMAT(fechaPago, '%Y-%m') AS mes,
  SUM(monto) AS total_pagado
FROM tb_pago
GROUP BY mes
ORDER BY mes;
";

$result = $pdo->query($sql);

$meses = [];
$montos = [];

while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
    $meses[] = $row['mes'];
    $montos[] = (float)$row['total_pagado'];
}
?>


<head>
  <meta charset="UTF-8">
  <title>📈 Evolución Mensual de Pagos</title>
  <?php include('../../includes/head.php'); ?>
  <script src="https://code.highcharts.com/highcharts.js"></script>
</head>


<div class="container my-5">
  <h4 class="mb-4">📉 Evolución Mensual de Pagos</h4>
  <div id="grafico_pagos" style="height: 450px;"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  Highcharts.chart('grafico_pagos', {
    chart: {
      type: 'line'
    },
    title: {
      text: 'Pagos Registrados por Mes'
    },
    xAxis: {
      categories: <?= json_encode($meses) ?>,
      title: { text: 'Mes' }
    },
    yAxis: {
      title: {
        text: 'Monto Total (S/.)'
      }
    },
    tooltip: {
      valuePrefix: 'S/ '
    },
    series: [{
      name: 'Total Pagado',
      data: <?= json_encode($montos, JSON_NUMERIC_CHECK) ?>
    }]
  });
});
</script>
