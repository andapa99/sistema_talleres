<?php
include('../../config/db.php');
include('../../includes/auth.php');

$sql = "
SELECT 
  t.nombre AS taller,
  SUM(p.monto) AS total_ingresos
FROM tb_pago p
JOIN tb_inscripcion i ON p.inscripcionID = i.idInscripcion
JOIN tb_bloque_horario b ON i.bloqueID = b.idBloque
JOIN tb_taller t ON b.tallerID = t.idTaller
GROUP BY t.nombre
ORDER BY total_ingresos DESC
";

$result = $pdo->query($sql);
$talleres = [];
$ingresos = [];

while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
    $talleres[] = $row['taller'];
    $ingresos[] = (float)$row['total_ingresos'];
}
?>


<head>
  <?php include('../../includes/head.php'); ?>
  <script src="https://code.highcharts.com/highcharts.js"></script>
</head>


<div class="container my-5">
  <h4>💰 Talleres con más ingresos generados</h4>
  <div id="grafico" style="height: 500px;"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  Highcharts.chart('grafico', {
    chart: { type: 'column' },
    title: { text: 'Ingresos por Taller' },
    xAxis: {
      categories: <?= json_encode($talleres) ?>,
      title: { text: 'Taller' }
    },
    yAxis: {
      min: 0,
      title: { text: 'Total de Ingresos (S/)' }
    },
    series: [{
      name: 'Ingresos',
      data: <?= json_encode($ingresos, JSON_NUMERIC_CHECK) ?>
    }]
  });
});
</script>

