<!-- models/pagos/crearPagoModel.php -->
<?php
require_once(__DIR__ . '/../../config/db.php');

class CrearPagoModel {
    // Obtener los datos de la inscripción, estudiante, taller y tarifa activa
    public static function obtenerDatosInscripcion($inscripcionID) {
        global $pdo;
        $sql = "SELECT 
                e.idEstudiante, 
                t.idTaller AS tallerID, 
                e.nombre AS estudiante, 
                e.apellido, 
                e.dni, 
                t.nombre AS taller, 
                t.duracion,             
                b.turno, 
                b.aula,
                tf.matricula, 
                tf.pension, 
                tf.fechaInicio, 
                tf.fechaTermino
            FROM tb_inscripcion i
            JOIN tb_estudiante e ON i.estudianteID = e.idEstudiante
            JOIN tb_bloque_horario b ON i.bloqueID = b.idBloque
            JOIN tb_taller t ON b.tallerID = t.idTaller
            JOIN tb_tarifa tf ON tf.bloqueID = b.idBloque
            WHERE i.idInscripcion = ? 
              AND CURDATE() BETWEEN tf.fechaInicio AND tf.fechaTermino
            LIMIT 1
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$inscripcionID]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Verificar si ya se pagó matrícula en el rango de vigencia
    public static function yaPagoMatricula($estudianteID, $tallerID, $fechaInicio, $fechaTermino) {
        global $pdo;
        $sql = "
            SELECT COUNT(*) 
            FROM tb_pago p
            JOIN tb_inscripcion i ON p.inscripcionID = i.idInscripcion
            JOIN tb_bloque_horario bh ON i.bloqueID = bh.idBloque
            WHERE p.conceptoPago = 'MATRICULA'
              AND i.estudianteID = ?
              AND bh.tallerID = ?
              AND p.fechaPago BETWEEN ? AND ?
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$estudianteID, $tallerID, $fechaInicio, $fechaTermino]);
        return $stmt->fetchColumn() > 0;
    }

    // Registrar pago individual
    public static function registrarPago($inscripcionID, $fecha, $monto, $concepto, $metodo, $usuarioID) {
        global $pdo;
        $sql = "
            INSERT INTO tb_pago 
                (inscripcionID, fechaPago, monto, conceptoPago, metodoPago, usuarioID) 
            VALUES (?, ?, ?, ?, ?, ?)
        ";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$inscripcionID, $fecha, $monto, $concepto, $metodo, $usuarioID]);
    }
}
