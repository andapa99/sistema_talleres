<?php
require_once('../../public/tcpdf/tcpdf.php');
include('../../config/db.php');
include('../../includes/auth.php');

$inscripcionID = $_GET['id'] ?? null;
if (!$inscripcionID) die("ID de inscripción no válido.");

$stmt = $pdo->prepare("SELECT e.nombre, e.apellido, e.dni, t.nombre AS taller, tf.fechaTermino
    FROM tb_inscripcion i
    JOIN tb_estudiante e ON i.estudianteID = e.idEstudiante
    JOIN tb_bloque_horario b ON i.bloqueID = b.idBloque
    JOIN tb_taller t ON b.tallerID = t.idTaller
    JOIN tb_tarifa tf ON tf.bloqueID = b.idBloque
    WHERE i.idInscripcion = ? AND i.estado = 'APROBADO'");
$stmt->execute([$inscripcionID]);
$datos = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$datos) die("Certificado no disponible. Verifique si el estudiante ha aprobado.");

$pagos = $pdo->prepare("SELECT DISTINCT conceptoPago FROM tb_pago WHERE inscripcionID = ?");
$pagos->execute([$inscripcionID]);
$conceptos = $pagos->fetchAll(PDO::FETCH_COLUMN);
if (!in_array("MATRICULA", $conceptos) || !in_array("PENSION", $conceptos)) {
    die("El estudiante aún no ha completado los pagos.");
}

$stmtCert = $pdo->prepare("SELECT * FROM tb_certificado WHERE inscripcionID = ?");
$stmtCert->execute([$inscripcionID]);
$cert = $stmtCert->fetch(PDO::FETCH_ASSOC);
if (!$cert) {
    do {
        $codigo = strtoupper(bin2hex(random_bytes(5)));
        $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM tb_certificado WHERE codigo_verificacion = ?");
        $stmtCheck->execute([$codigo]);
    } while ($stmtCheck->fetchColumn() > 0);
    $pdo->prepare("INSERT INTO tb_certificado (inscripcionID, codigo_verificacion) VALUES (?,?)")
        ->execute([$inscripcionID, $codigo]);
} else {
    $codigo = $cert['codigo_verificacion'];
}

if (!defined('APP_URL')) {
    define('APP_URL', 'http://localhost/sistema_talleres');
}
$urlValidacion = "Este certificado fue emitido por la Escuela Técnica de Capacitación Industrial Municipal a favor de ".$datos['nombre'] . " " . $datos['apellido'].", identificado(a) con ".$datos['dni'].", por haber culminado satisfactoriamente el taller de ".$datos['taller'].".
Fecha de finalización: " . date('d/m/Y', strtotime($datos['fechaTermino'])).".
Código de validación: ".$codigo.".

Entidad: Escuela Técnica de Capacitación Industrial Municipal
Fecha de emisión: ".$fechaActual ;

// APP_URL . "/views/certificados/validar_certificado.php?codigo=$codigo"; USAR SI SE SUBE A LA WEB

$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('ESTECIM');
$pdf->SetTitle('Certificado de Finalización');
$pdf->SetPrintHeader(false);
$pdf->SetPrintFooter(false);
$pdf->SetMargins(18, 15, 18);
$pdf->AddPage();

// Marca de agua suave
$pdf->SetAlpha(0.08);
$pdf->Image('../../public/img/STECIM.png', 40, 60, 130, 130, '', '', '', false, 300, '', false, false, 0);
$pdf->SetAlpha(1);

// Logo principal
$pdf->Image('../../public/img/STECIM.png', 95, 20, 20);

// Título principal
$pdf->SetY(40);
$pdf->SetFont('times', 'B', 18);
$pdf->SetTextColor(28, 41, 87);
$pdf->Cell(0, 10, 'ESCUELA TÉCNICA DE CAPACITACIÓN INDUSTRIAL', 0, 1, 'C');
$pdf->Cell(0, 8, 'MUNICIPAL', 0, 1, 'C');
$pdf->SetFont('helvetica', 'B', 15);
$pdf->SetTextColor(50, 50, 50);
$pdf->Cell(0, 8, 'CERTIFICADO DE FINALIZACIÓN', 0, 1, 'C');

$pdf->Ln(5);

// Cuerpo
$pdf->SetFont('helvetica', '', 12);
$pdf->SetTextColor(50, 50, 50);
$texto = "Por medio del presente, se deja constancia que el(la) estudiante

";
$texto .= "<span style='font-size:14px; font-weight:bold; color:#192468;'>" .
    strtoupper($datos['nombre'] . " " . $datos['apellido']) .
    "</span>, identificado(a) con DNI N.º <span style='font-weight:bold;'>" . $datos['dni'] . "</span>,

ha culminado satisfactoriamente el taller de <span style='font-size:13px;font-weight:bold;'>" .
    strtoupper($datos['taller']) . "</span>,

desarrollado en nuestra institución como parte del programa de formación técnica.";
$pdf->writeHTMLCell(0, 0, '', '', $texto, 0, 1, false, true, 'C');

// Fecha de finalización
$pdf->Ln(3);
$pdf->SetFont('helvetica', 'B', 12);
$pdf->SetTextColor(35, 90, 130);
$pdf->Cell(0, 10, "Fecha de finalización del taller: " . date('d/m/Y', strtotime($datos['fechaTermino'])), 0, 1, 'C');
$pdf->SetFont('helvetica', '', 11);
$pdf->SetTextColor(40, 40, 40);
$pdf->MultiCell(0, 7, "\nSe emite el presente certificado a solicitud del interesado(a) y para los fines que estime conveniente.\n", 0, 'C');

// cambiar desde aca
// --- POSICIÓN DE FIRMA EN EL CERTIFICADO ---
// (ajusta $firmaX y $firmaY según tu plantilla)
$firmaX = 80;    // Coordenada X de la firma (ajustar según ancho de página y márgenes)
$firmaY = 160;   // Coordenada Y de la firma (más abajo de la línea del certificado)
$firmaAncho = 60; // Ancho de la firma en mm (ajusta según imagen)
$firmaAlto = 25;  // Alto de la firma en mm

// Línea (debajo de la firma)
$lineaY = $firmaY + $firmaAlto - 5; // Un poco más abajo del final de la firma
$pdf->SetDrawColor(0, 0, 0);
$pdf->Line($firmaX, $lineaY, $firmaX + $firmaAncho, $lineaY);

// Inserta la firma escaneada
$pdf->Image('../../public/img/a.png', $firmaX, $firmaY, $firmaAncho, $firmaAlto, 'PNG');

// Nombre y cargo
$pdf->SetFont('helvetica', 'B', 10); // Negrita para nombre
$pdf->SetXY($firmaX, $lineaY + 2); // Justo debajo de la línea
$pdf->Cell($firmaAncho, 6, "NOMBRE DEL JEFE DE ESTECIM", 0, 2, 'C', false);
$pdf->SetFont('helvetica', '', 9); // Normal para cargo
$pdf->Cell($firmaAncho, 4, "GERENTE GENERAL", 0, 2, 'C', false);

// hasta aca 

// --- Bloque de QR y código alineado en la parte inferior izquierda ---
$qrX = 30;
$qrY = 235; // 235mm es aprox 6cm del borde inferior (ajusta según tu hoja y márgenes)
$qrSize = 32;

// Código de validación separado ARRIBA
$pdf->SetXY($qrX, $qrY -13); // 11mm arriba del QR
$pdf->SetFont('courier', 'B', 8);
$pdf->SetTextColor(48, 60, 48);
$pdf->Cell($qrSize + 20, 6, "Código de validación:", 0, 2, 'L', false);
$pdf->SetFont('courier', 'B', 8);
$pdf->Cell($qrSize + 20, 3, $codigo, 0, 2, 'L', false);

// QR
$pdf->SetXY($qrX, $qrY);
$pdf->write2DBarcode($urlValidacion, 'QRCODE,M', $qrX, $qrY, $qrSize, $qrSize, array(
    'border' => 0,
    'vpadding' => '0',
    'hpadding' => '0'
), 'N');

// Leyenda bajo QR
$pdf->SetXY($qrX, $qrY + $qrSize + 3); // Más separación abajo del QR
$pdf->SetFont('helvetica', '', 8);
$pdf->SetTextColor(60, 70, 120);
$pdf->Cell($qrSize + 2, 5, "Valide su certificado aquí", 0, 0, 'L');

// --- Fecha alineada abajo derecha ---
$pdf->SetFont('helvetica', '', 10);
$pdf->SetTextColor(50, 50, 50);
$pdf->SetXY(-90, 250); // 272mm desde arriba (ajusta para que no salga fuera de la hoja)
$pdf->Cell(75, 8, "JLO - Perú, " . date('d/m/Y'), 0, 0, 'R', false);

// --- SALIDA ---
$pdf->Output("certificado_" . $datos['dni'] . ".pdf", "I");
