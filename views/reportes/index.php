<?php
include('../../config/db.php'); // Asegúrate que $pdo está bien definido
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <?php include('../../includes/head.php'); ?>
</head>

<body class="hold-transition layout-top-nav">
    <div class="wrapper">
        <?php include('../../includes/navbar.php'); ?>
        <div class="content-wrapper">
            <div class="content-header">
                <div class="container">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0"><small>📊 Generar Reportes</small></h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="<?= APP_URL ?>/views/">Inicio</a></li>
                                <li class="breadcrumb-item active">Reportes</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content">
                <div class="container">
                    <div class="card shadow p-4">
                        <form method="GET" action="exportar_reporte.php"
                            class="card p-4 shadow-sm bg-white border rounded-4 needs-validation" novalidate>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="tipo" class="form-label">🗂️ Tipo de Reporte</label>
                                    <select name="tipo" id="tipo" class="form-control" required>
                                        <option value="pagos">Pagos</option>
                                        <option value="inscripciones">Inscripciones</option>
                                    </select>
                                    <div class="invalid-feedback">Selecciona el tipo de reporte.</div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="taller" class="form-label">🏫 Taller</label>
                                    <select name="taller" id="taller" class="form-control">
                                        <option value="">Todos</option>
                                        <?php
                                        $stmt = $pdo->query("SELECT idTaller, nombre FROM tb_taller ORDER BY nombre ASC");
                                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                            echo '<option value="' . $row['idTaller'] . '">' . htmlspecialchars($row['nombre']) . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="mes" class="form-label">🗓️ Mes</label>
                                    <select name="mes" id="mes" class="form-control">
                                        <option value="">Todos</option>
                                        <?php
                                        $meses = [
                                            1 => 'Enero',
                                            2 => 'Febrero',
                                            3 => 'Marzo',
                                            4 => 'Abril',
                                            5 => 'Mayo',
                                            6 => 'Junio',
                                            7 => 'Julio',
                                            8 => 'Agosto',
                                            9 => 'Septiembre',
                                            10 => 'Octubre',
                                            11 => 'Noviembre',
                                            12 => 'Diciembre'
                                        ];
                                        foreach ($meses as $i => $nombreMes) {
                                            echo "<option value=\"$i\">$nombreMes</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="col-md-2 mb-3">
                                    <label for="anio" class="form-label">📅 Año</label>
                                    <select name="anio" id="anio" class="form-control">
                                        <option value="">Todos</option>
                                        <?php
                                        $actual = date('Y');
                                        for ($a = $actual; $a >= ($actual - 5); $a--)
                                            echo "<option value=\"$a\">$a</option>";
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button type="submit" name="exportar" value="excel" class="btn btn-success w-50 mr-2">
                                    <i class="fas fa-file-excel"></i> Exportar a Excel
                                </button>
                                <button type="submit" name="exportar" value="pdf" class="btn btn-danger w-50">
                                    <i class="fas fa-file-pdf"></i> Exportar a PDF
                                </button>
                            </div>
                        </form>
                        <script>
                            (function () {
                                'use strict';
                                const forms = document.querySelectorAll('.needs-validation');
                                Array.from(forms).forEach(form => {
                                    form.addEventListener('submit', event => {
                                        if (!form.checkValidity()) {
                                            event.preventDefault();
                                            event.stopPropagation();
                                        }
                                        form.classList.add('was-validated');
                                    });
                                });
                            })();
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include('../../includes/copy.php'); ?>
    <?php include('../../includes/footer.php'); ?>
</body>

</html>