<?php
include('../../config/db.php'); // Ajusta la ruta si es necesario

require_once __DIR__ . '/../../public/excel/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$taller = $_GET['taller'] ?? '';
$mes = $_GET['mes'] ?? '';
$anio = $_GET['anio'] ?? '';
$tipoExport = $_GET['exportar'] ?? '';
$tipoReporte = $_GET['tipo'] ?? 'pagos';

$where = [];
$params = [];

$aliasTaller = ($tipoReporte == 'inscripciones') ? 'bh' : 'b';
$aliasFecha = ($tipoReporte == 'inscripciones') ? 'i.fechaInscripcion' : 'p.fechaPago';

if ($taller !== '') {
    $where[] = "$aliasTaller.tallerID = :taller";
    $params[':taller'] = $taller;
}
if ($mes !== '') {
    $where[] = "MONTH($aliasFecha) = :mes";
    $params[':mes'] = $mes;
}
if ($anio !== '') {
    $where[] = "YEAR($aliasFecha) = :anio";
    $params[':anio'] = $anio;
}
$whereSQL = count($where) ? "WHERE " . implode(' AND ', $where) : "";

if ($tipoReporte === 'inscripciones') {
    $sql = "SELECT
                t.nombre AS Taller,
                CONCAT(e.nombre, ' ', e.apellido) AS Estudiante,
                DATE_FORMAT(i.fechaInscripcion, '%d/%m/%Y %H:%i') AS Fecha_Inscripcion,
                bh.turno AS Turno,
                bh.aula AS Aula,
                i.estado AS Estado
            FROM tb_inscripcion i
            JOIN tb_estudiante e ON i.estudianteID = e.idEstudiante
            JOIN tb_bloque_horario bh ON i.bloqueID = bh.idBloque
            JOIN tb_taller t ON bh.tallerID = t.idTaller
            $whereSQL
            ORDER BY i.fechaInscripcion DESC";
} else { // pagos
    $sql = "SELECT 
                t.nombre AS Taller, 
                DATE_FORMAT(p.fechaPago, '%d/%m/%Y') AS Fecha, 
                p.monto AS Monto, 
                p.conceptoPago AS Concepto, 
                p.metodoPago AS Metodo,
                (SELECT CONCAT(nombre, ' ', apellido) FROM tb_estudiante e 
                  WHERE e.idEstudiante = i.estudianteID LIMIT 1) AS Estudiante
            FROM tb_pago p
            JOIN tb_inscripcion i ON p.inscripcionID = i.idInscripcion
            JOIN tb_bloque_horario b ON i.bloqueID = b.idBloque
            JOIN tb_taller t ON b.tallerID = t.idTaller
            $whereSQL
            ORDER BY p.fechaPago DESC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$datos = $stmt->fetchAll(PDO::FETCH_ASSOC);

function getColumnLetter($colNumber) {
    $dividend = $colNumber;
    $columnName = '';
    while ($dividend > 0) {
        $modulo = ($dividend - 1) % 26;
        $columnName = chr(65 + $modulo) . $columnName;
        $dividend = intval(($dividend - $modulo) / 26);
    }
    return $columnName;
}

// --- Exportar a Excel (.xlsx) ---
if ($tipoExport === 'excel') {
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    if (!empty($datos)) {
        // Encabezados
        $col = 1;
        foreach (array_keys($datos[0]) as $header) {
            $colLetter = getColumnLetter($col);
            $sheet->setCellValue($colLetter . '1', $header);
            $col++;
        }
        // Datos
        $rowNum = 2;
        foreach ($datos as $row) {
            $col = 1;
            foreach ($row as $cell) {
                $colLetter = getColumnLetter($col);
                $sheet->setCellValue($colLetter . $rowNum, $cell);
                $col++;
            }
            $rowNum++;
        }
    }

    // Descargar archivo .xlsx
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="reporte_'.$tipoReporte.'.xlsx"');
    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
}

// --- Exportar a PDF (requiere mPDF) ---
if ($tipoExport === 'pdf') {
    require_once __DIR__ . '/../../public/pdf/vendor/autoload.php'; // Ajusta la ruta
    $html = "<h2>Reporte de " . ucfirst($tipoReporte) . "</h2><table border='1' cellpadding='4' cellspacing='0'><tr>";
    if (!empty($datos)) {
        foreach (array_keys($datos[0]) as $col) $html .= "<th style='background:#eee;'>$col</th>";
        $html .= "</tr>";
        foreach ($datos as $row) {
            $html .= "<tr>";
            foreach ($row as $cell) $html .= "<td>".htmlspecialchars($cell)."</td>";
            $html .= "</tr>";
        }
    } else {
        $html .= "<td colspan='6'>No hay datos para los filtros seleccionados</td></tr>";
    }
    $html .= "</table>";
    $mpdf = new \Mpdf\Mpdf(['utf-8', 'A4']);
    $mpdf->WriteHTML($html);
    $mpdf->Output('reporte_'.$tipoReporte.'.pdf', 'D');
    exit;
}

// --- Vista previa en pantalla (opcional) ---
echo "<h2>Resultados de " . ucfirst($tipoReporte) . "</h2>";
if (!empty($datos)) {
    echo "<table border='1'><tr>";
    foreach (array_keys($datos[0]) as $col) echo "<th>$col</th>";
    echo "</tr>";
    foreach ($datos as $row) {
        echo "<tr>";
        foreach ($row as $cell) echo "<td>$cell</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No hay resultados.</p>";
}
?>
