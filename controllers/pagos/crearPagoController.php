<!-- controllers/pagos/crearPagoController.php -->
<?php
require_once(__DIR__ . '/../../models/pagos/crearPagoModel.php');

class crearPagoController {
    public static function procesarPago($inscripcionID, $post, $usuarioID) {
        $datos = crearPagoModel::obtenerDatosInscripcion($inscripcionID);
        if (!$datos) return ['error' => "No se encontró inscripción válida o tarifa activa."];

        $conceptos = $post['conceptos'] ?? [];
        $metodo = $post['metodoPago'] ?? '';
        $fecha = date('Y-m-d');

        if (empty($usuarioID)) return ['error' => "Usuario no identificado."];

        foreach ($conceptos as $concepto => $cantidad) {
            if ($concepto === 'MATRICULA') {
                $yaPago = crearPagoModel::yaPagoMatricula(
                    $datos['idEstudiante'],
                    $datos['tallerID'],
                    $datos['fechaInicio'],
                    $datos['fechaTermino']
                );
                if ($yaPago) {
                    return ['warning' => "⚠️ Ya se registró matrícula para este estudiante en este taller durante esta vigencia."];
                }
            }

            $monto = $concepto === 'MATRICULA' ? $datos['matricula'] : $datos['pension'];
            for ($i = 0; $i < $cantidad; $i++) {
                crearPagoModel::registrarPago($inscripcionID, $fecha, $monto, $concepto, $metodo, $usuarioID);
            }
        }

        return ['exito' => "¡Pago registrado por {$datos['estudiante']} {$datos['apellido']}!"];
    }
}
