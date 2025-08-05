<?php
// models/taller/TallerModel.php
require_once __DIR__ . '/../../config/db.php';

class TallerModel
{
    /**
     * Devuelve la lista de profesores activos
     */
    public static function getProfesoresActivos(): array
    {
        global $pdo;
        $stmt = $pdo->query("SELECT idProfesor, nombreprof, apellidoprof
            FROM tb_profesor
            WHERE estadoProf = 1
            ORDER BY nombreprof
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Inserta un nuevo taller en la base de datos
     * @return bool Éxito de la operación
     */
    public static function crearTaller(string $nombre, string $descripcion, int $duracion, int $profesorID): bool
    {
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO tb_taller 
        (nombre, descripcion, duracion, profesorID) 
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([
            $nombre,
            $descripcion,
            $duracion,
            $profesorID
        ]);
    }
}
