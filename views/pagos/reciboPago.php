<?php
include '../../public/pdf/vendor/autoload.php';
include '../../config/db.php';

// 1. Obtener idRecibo desde GET
$idRecibo = $_GET['idRecibo'] ?? null;
if (!$idRecibo) die("Recibo no encontrado.");

// 2. Obtener los datos del recibo snapshot
$sql = "SELECT * FROM tb_recibo_pago WHERE idRecibo = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$idRecibo]);
$recibo = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$recibo) die("Recibo no encontrado.");

// Datos snapshot
$nombreAlumno = $recibo['nombreAlumno'] ?? '';
$apellidoAlumno = $recibo['apellidoAlumno'] ?? '';
$taller = $recibo['taller'] ?? '';
$montoTotal = $recibo['montoTotal'] ?? $recibo['monto'] ?? '';
$montoLetras = $recibo['montoLetras'] ?? '';
$correlativo = $recibo['correlativo'] ?? '';

// Separar conceptos, montos y métodos en arrays
$conceptos = isset($recibo['conceptos']) ? explode(',', $recibo['conceptos']) : [];
$montos = isset($recibo['montos']) ? explode(',', $recibo['montos']) : [];
$metodos = isset($recibo['metodos']) ? explode(',', $recibo['metodos']) : [];

// AGRUPAR CONCEPTOS PARA MOSTRAR CANTIDAD Y TOTAL
$detallesAgrupados = [];
foreach ($conceptos as $i => $concepto) {
    $monto = isset($montos[$i]) ? floatval($montos[$i]) : 0;
    $metodo = isset($metodos[$i]) ? $metodos[$i] : '';
    if (!isset($detallesAgrupados[$concepto])) {
        $detallesAgrupados[$concepto] = [
            'concepto' => $concepto,
            'monto' => $monto,
            'cantidad' => 1,
            'total' => $monto,
            'metodo' => $metodo
        ];
    } else {
        $detallesAgrupados[$concepto]['cantidad'] += 1;
        $detallesAgrupados[$concepto]['total'] += $monto;
    }
}

// Tabla de detalle de conceptos
$detalle = '';
if (count($detallesAgrupados) > 0) {
    $detalle .= '<table style="width:100%;border-collapse:collapse;border:1px solid #aaa;margin-bottom:10px;">
    <tr style="background:#e3e9ff;">
        <th style="border:1px solid #aaa;padding:3px;">Concepto</th>
        <th style="border:1px solid #aaa;padding:3px;">Monto (S/)</th>
        <th style="border:1px solid #aaa;padding:3px;">Cantidad</th>
        <th style="border:1px solid #aaa;padding:3px;">Total (S/)</th>
        <th style="border:1px solid #aaa;padding:3px;">Método</th>
    </tr>';
    foreach ($detallesAgrupados as $row) {
        $detalle .= '<tr>
            <td style="border:1px solid #aaa;padding:3px;" class="dato-valor">'.htmlspecialchars($row['concepto']).'</td>
            <td style="border:1px solid #aaa;padding:3px;text-align:right;">'.number_format($row['monto'],2).'</td>
            <td style="border:1px solid #aaa;padding:3px;text-align:center;">'.$row['cantidad'].'</td>
            <td style="border:1px solid #aaa;padding:3px;text-align:right;">'.number_format($row['total'],2).'</td>
            <td style="border:1px solid #aaa;padding:3px;text-align:center;">'.htmlspecialchars($row['metodo']).'</td>
        </tr>';
    }
    $detalle .= '</table>';
}

// 4. HTML Recibo (adapta rutas imágenes si usas otra estructura)
$html = '
<style>
.recibo-box {
  border: 2px solid #1A237E;
  border-radius: 14px;
  padding: 12px 16px 12px 16px;
  width: 680px;
  font-family: Arial, Helvetica, sans-serif;
  color: #101e4c;
  margin: 0 auto;
  font-size: 16px;
}
.tabla-recibo {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 7px;
}
.tabla-recibo td, .tabla-recibo th {
  font-size: 16px;
  padding: 4px 6px;
  vertical-align: middle;
}
.cabecera {
  text-align: center;
  font-weight: bold;
  font-size: 19px;
  letter-spacing: 1px;
  color: #101e4c;
}
.titulo-escuela {
  font-size: 27px;
  color: #17245A;
  text-align: center;
  font-weight: bold;
  letter-spacing: 2px;
  margin-bottom: 4px;
  text-shadow: 0 1px 0 #dbe2fa;
}
.label { font-weight: bold; color: #101e4c; }
.campo {
  min-width: 220px;
  display: inline-block;
  height: 18px;
}
.soles {
  float:right;
  font-weight: bold;
  color: #101e4c;
  font-size: 16px;
}
.recibo-nro {
  font-weight: bold;
  font-size: 17px;
}
.resaltado {
  color: #c00;
  letter-spacing:2px;
  font-weight: bold;
  font-size: 17px;
}
.firma {
  font-weight: bold;
  text-align: center;
  padding-top: 6px;
  font-size: 15px;
  color: #101e4c;
}
.cuadro-fecha {
  padding: 2px 10px;
  margin-left: 8px;
  font-size: 13px;
  font-weight: bold;
  letter-spacing: 2px;
}
.logo-img {
  height: 65px;
  width: auto;
}
/* ----- Cambia fuente de los DATOS DINÁMICOS ----- */
.dato-valor {
  font-family: "Courier New", Courier, monospace;
  color: #111;
  font-weight: bold;
  font-size: 16px;
}
@page { margin: 0mm; }
</style>
<div style="height: 15px"></div>
<div class="recibo-box">
  <table class="tabla-recibo">
    <tr>
      <td style="width:80px;vertical-align:top;">
        <img src="../../public/img/logoJLO.png" class="logo-img">
      </td>
      <td colspan="2" style="text-align:center;">
        <div class="cabecera">
          MUNICIPALIDAD DISTRITAL DE JOSÉ LEONARDO ORTIZ
        </div>
        <div style="font-size:14px;letter-spacing:1px;">ESCUELA TÉCNICA DE CAPACITACIÓN INDUSTRIAL MUNICIPAL</div>
        <div class="titulo-escuela"></div> <br>
      </td>
      <td style="width:80px;vertical-align:top;text-align:right;">
        <img src="../../public/img/STECIM.png" class="logo-img">
      </td>
    </tr>
    <tr>
      <td colspan="2" style="font-size:16px;">
        <span class="recibo-nro">RECIBO: B - Nº <span class="resaltado dato-valor">' . htmlspecialchars($correlativo) . '</span></span>
      </td>
      <td colspan="2" style="font-size:16px;text-align:right;">
        <span class="soles">S/ <span class="dato-valor">' . htmlspecialchars($montoTotal) . '</span></span>
      </td>
    </tr>
    <tr><td colspan="4" style="height:7px"></td></tr>
    <tr>
      <td class="label">Sr.(a):</td>
      <td colspan="3"><span class="campo dato-valor">' . htmlspecialchars($nombreAlumno . ' ' . $apellidoAlumno) . '</span></td>
    </tr>
    <tr>
      <td class="label">Son:</td>
      <td colspan="2"><span class="campo dato-valor">' . htmlspecialchars($montoLetras) . '</span></td>
    </tr>
    <tr>
      <td class="label">Curso Taller:</td>
      <td colspan="3"><span class="campo dato-valor">' . htmlspecialchars($taller) . '</span></td>
    </tr>
    <tr>
      <td colspan="4">
        <b>Detalle del pago:</b>
        ' . $detalle . '
      </td>
    </tr>
    <!-- MÁS ESPACIO ANTES DE LA FIRMA -->
    <tr><td colspan="4" style="height:10px"></td></tr>
<tr>
  <td colspan="2" style="text-align:center; vertical-align:top; height:110px;">
    <img src="../../public/img/1.png" 
         style="height:110px; display:block; margin:-5px auto 0 auto;">
  </td>
  <td colspan="2" style="text-align:right; vertical-align:top;">
    <div style="float:right;width:37%;text-align:right;">
      José Leonardo Ortiz<br>
      <span class="cuadro-fecha">&nbsp;DIA&nbsp;&nbsp;MES&nbsp;&nbsp;AÑO&nbsp;</span><br>
      <span class="cuadro-fecha">&nbsp;&nbsp;'.date('d').'&nbsp;&nbsp;&nbsp;&nbsp;'.date('m').'&nbsp;&nbsp;&nbsp;'.date('Y').'</span>
    </div>
  </td>
</tr>

  </table>
</div>
';

// 5. Genera el PDF
$mpdf = new \Mpdf\Mpdf([
  'format' => [204, 140], // Más grande (A5 apaisado)
  'margin_left' => 5,
  'margin_right' => 5,
  'margin_top' => 20,      // Margen superior bajo
  'margin_bottom' => 8
]);
$mpdf->WriteHTML($html);
$mpdf->Output('recibo_pago.pdf', \Mpdf\Output\Destination::INLINE);
