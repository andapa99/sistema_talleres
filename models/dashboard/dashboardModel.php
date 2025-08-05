<?php
require_once(__DIR__ . '/../../config/db.php');

class DashboardModel {

    public static function inscritosPorTallerActual() {
    global $pdo;
    $stmt = $pdo->query("
        SELECT t.nombre AS taller, COUNT(*) AS total_inscritos
        FROM tb_inscripcion i
        JOIN tb_bloque_horario b ON i.bloqueID = b.idBloque
        JOIN tb_taller t ON b.tallerID = t.idTaller
        GROUP BY t.nombre
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


    public static function pagosPorMes() {
        global $pdo;
        $stmt = $pdo->query("
            SELECT 
                DATE_FORMAT(fechaPago, '%b') AS mes,
                SUM(monto) AS total_pagado
            FROM tb_pago
            GROUP BY mes
            ORDER BY STR_TO_DATE(mes, '%b')
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
public static function inscritosPorTallerPorAnio($anio) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT t.nombre AS taller, COUNT(i.idInscripcion) AS total_inscritos
        FROM tb_taller t
        LEFT JOIN tb_bloque_horario b ON t.idTaller = b.tallerID
        LEFT JOIN tb_inscripcion i ON b.idBloque = i.bloqueID AND YEAR(i.fechaInscripcion) = :anio
        GROUP BY t.nombre
        ORDER BY t.nombre
    ");
    $stmt->execute(['anio' => $anio]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}




}