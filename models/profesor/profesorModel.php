<?php
// models/ProfesorModel.php
require_once __DIR__ . '/../../config/db.php';

class ProfesorModel
{
    public static function allActive(): array
    {
        global $pdo;
        $stmt = $pdo->query("
            SELECT idProfesor, nombreprof, apellidoprof
            FROM tb_profesor
            WHERE estadoProf = 1
            ORDER BY nombreprof
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function existsByDni(string $dni): bool
    {
        global $pdo;
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM tb_profesor WHERE dni = ?");
        $stmt->execute([$dni]);
        return $stmt->fetchColumn() > 0;
    }


    public static function create(array $data): bool
    {
        global $pdo;
        $stmt = $pdo->prepare("
            INSERT INTO tb_profesor 
              (nombreprof, apellidoprof, dni, direccion, telefono, estadoProf) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['nombre'],
            $data['apellido'],
            $data['dni'],
            $data['direccion'],
            $data['telefono'],
            $data['estado']  
        ]);
    }

    
}
