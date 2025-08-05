<?php
require_once __DIR__ . '/../../config/db.php';

class ModelEditar
{
    public static function buscarPorID(int $id): ?array
    {
        global $pdo;
        $stmt = $pdo->prepare("
            SELECT t.idTaller, t.nombre, t.descripcion, t.duracion, t.profesorID,
                   p.nombreprof, p.apellidoprof
            FROM tb_taller t
            LEFT JOIN tb_profesor p ON t.profesorID = p.idProfesor
            WHERE t.idTaller = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function actualizar(int $id, array $data): bool
    {
        global $pdo;
        $stmt = $pdo->prepare("
            UPDATE tb_taller
            SET nombre      = :nombre,
                descripcion = :descripcion,
                duracion    = :duracion,
                profesorID  = :profesorID
            WHERE idTaller = :id
        ");
        return $stmt->execute([
            ':nombre'      => $data['nombre'],
            ':descripcion' => $data['descripcion'],
            ':duracion'    => $data['duracion'],
            ':profesorID'  => $data['profesorID'],
            ':id'          => $id,
        ]);
    }
}
