<?php
require_once(__DIR__ . '/../../config/db.php');
// models/estudiantes/estudianteModel.php
class EstudianteModel {
    public static function obtenerTodos() {
        global $pdo;
        $stmt = $pdo->query("SELECT * FROM tb_estudiante ORDER BY apellido ASC, nombre ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function buscarPorDni($dni) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM tb_estudiante WHERE dni = ?");
        $stmt->execute([$dni]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function talleresPorEstudiante($id) {
        global $pdo;
        $stmt = $pdo->prepare("
            SELECT t.nombre 
            FROM tb_inscripcion i
            JOIN tb_bloque_horario b ON i.bloqueID = b.idBloque
            JOIN tb_taller t ON b.tallerID = t.idTaller
            WHERE i.estudianteID = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function registrar($data, $archivo) {
        global $pdo;

        // Validaciones deben hacerse en el controlador

        $foto = '';
        if (!empty($archivo['name'])) {
            $nombreArchivo = date('YmdHis') . '_' . $archivo['name'];
            $ext = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));
            $permitidos = ['jpg', 'jpeg', 'png', 'gif'];
            if (in_array($ext, $permitidos)) {
                $ruta = __DIR__ . '/../../public/img/fotoEstu/' . $nombreArchivo;
                move_uploaded_file($archivo['tmp_name'], $ruta);
                $foto = $nombreArchivo;
            }
        }

        $stmt = $pdo->prepare("INSERT INTO tb_estudiante 
            (nombre, apellido, dni, telefono, correo, direccion, fechaNac, foto) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['nombre'], $data['apellido'], $data['dni'],
            $data['telefono'], $data['correo'], $data['direccion'],
            $data['fechaNac'], $foto
        ]);
        return $pdo->lastInsertId();
    }
}
