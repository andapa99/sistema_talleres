<!-- models/inscripciones/inscripcionModel.php -->
<?php
require_once(__DIR__ . '/../../config/db.php');

class InscripcionModel {
    public static function obtenerTodas() {
        global $pdo;
        $sql = "SELECT 
                    i.idInscripcion,
                    e.nombre AS estudiante_nombre,
                    e.apellido AS estudiante_apellido,
                    e.dni,
                    t.nombre AS taller_nombre,
                    b.turno,
                    b.aula,
                    u.nombreUsu AS usuario_nombre,
                    i.fechaInscripcion,
                    i.estado
                FROM tb_inscripcion i
                JOIN tb_estudiante e ON i.estudianteID = e.idEstudiante
                JOIN tb_bloque_horario b ON i.bloqueID = b.idBloque
                JOIN tb_taller t ON b.tallerID = t.idTaller
                JOIN tb_usuario u ON i.usuarioID = u.idUsuario
                ORDER BY i.fechaInscripcion DESC";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtenerPorID($id) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM tb_inscripcion WHERE idInscripcion = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function actualizarEstado($id, $estado) {
        global $pdo;
        $stmt = $pdo->prepare("UPDATE tb_inscripcion SET estado = ? WHERE idInscripcion = ?");
        return $stmt->execute([$estado, $id]);
    }
}
