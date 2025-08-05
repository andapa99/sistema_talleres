<?php
include('../../config/db.php');
include('../../includes/auth.php');

$sql = "SELECT t.nombre AS taller, COUNT(*) AS total_inscritos
        FROM tb_inscripcion i
        JOIN tb_bloque_horario b ON i.bloqueID = b.idBloque
        JOIN tb_taller t ON b.tallerID = t.idTaller
        GROUP BY t.nombre";

$result = $pdo->query($sql);

$talleres = [];
$inscritos = [];

while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
    $talleres[] = $row['taller'];
    $inscritos[] = (int) $row['total_inscritos'];
}

$categoriesJSON = json_encode($talleres);
$inscritosJSON = json_encode($inscritos, JSON_NUMERIC_CHECK);
?>



<head>
    <meta charset="utf-8">
    <title>📊 Reportes del Sistema</title>
    <?php include('../../includes/head.php'); ?>
    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.8.2/jquery.min.js"></script>
 
</head>

<body class="bg-light">


    <div id="container" style="width:100%; height:400px;"></div>

<?php if (!empty($talleres) && !empty($inscritos)): ?>
<script type="text/javascript">
$(function () {
    var categories = <?= $categoriesJSON ?>;
    var data = <?= $inscritosJSON ?>;

    Highcharts.chart('container', {
        chart: { type: 'column' },
        title: { text: 'Cantidad de estudiantes inscritos por taller' },
        xAxis: {
            categories: categories,
            title: { text: 'Talleres' },
            labels: { style: { fontSize: '13px' } }
        },
        yAxis: {
            min: 0,
            title: { text: 'Número de Estudiantes Inscritos' }
        },
        legend: { enabled: false },
        tooltip: { pointFormat: '<b>{point.y} estudiantes</b>' },
        series: [{
            name: 'Inscritos',
            data: data
        }]
    });
});
</script>
<?php else: ?>
  <div class="alert alert-warning text-center mt-4">
    ⚠️ No hay datos de inscripción disponibles para mostrar el gráfico.
  </div>
<?php endif; ?>

<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
