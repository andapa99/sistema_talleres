<?php
// controllers/estudiantes/busquedaDNI.php
require_once __DIR__ . '/../../config/db.php';
header('Content-Type: application/json; charset=utf-8');

// Validar parámetro
if (!isset($_GET['dni']) || !preg_match('/^\d{8}$/', $_GET['dni'])) {
    http_response_code(400);
    echo json_encode(['error' => 'DNI inválido']);
    exit;
}

$token = 'apis-token-17226.R8u8YOwOLVaJBxWXrFBCWTln4A6qpfiw';
$dni   = $_GET['dni'];

// Llamada a la API
$curl = curl_init();
curl_setopt_array($curl, [
  CURLOPT_URL            => 'https://api.apis.net.pe/v2/reniec/dni?numero=' . $dni,
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_SSL_VERIFYPEER => false,
  CURLOPT_HTTPHEADER     => [
    'Referer: https://apis.net.pe/consulta-dni-api',
    'Authorization: Bearer ' . $token
  ],
]);
$response = curl_exec($curl);
$err      = curl_error($curl);
curl_close($curl);

if ($err) {
    http_response_code(500);
    echo json_encode(['error' => 'Error en CURL: ' . $err]);
    exit;
}

// Decodificar
$data = json_decode($response, true);

// Comprobar campo correcto (la API devuelve "nombres", no "nombre")
if (isset($data['nombres'])) {
    echo json_encode([
      'nombre'   => $data['nombres'],
      'apellido' => trim(($data['apellidoPaterno'] ?? '') . ' ' . ($data['apellidoMaterno'] ?? ''))
    ]);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'No se encontró el DNI']);
}
