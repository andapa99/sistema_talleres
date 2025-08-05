<?php

define('SERVIDOR','localhost');
define('USUARIO','root');
define('PASSWORD','');
define('BD','sis_talleres');

define('APP_NAME','SISTEMA TALLERES');
define('APP_URL','http://localhost/sistema_talleres');
define('KEY_API_MAPS','');

$servidor = "mysql:dbname=".BD.";host=".SERVIDOR;

try {
  $pdo = new PDO($servidor, USUARIO, PASSWORD, array(PDO::MYSQL_ATTR_INIT_COMMAND=>"SET NAMES utf8"));
  // echo "CONEXION EXITOSA";
} catch (PDOException $e) {
  print_r($e);
  echo "NO SE PUDO CONECTAR A LA BASE DE DATOS";
}

date_default_timezone_set("America/Lima");
$fechaHora = date('Y-m-d H:i:s');

$fechaActual = date('Y-m-d');
$fechaDia = date('d');
$fechaMes = date('m');
$fechaAnio = date('Y');
$meses = [
    1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril', 5 => 'Mayo', 6 => 'Junio',
    7 => 'Julio', 8 => 'Agosto', 9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
];
$fechaMesName = $meses[date('n')]; // date('n') devuelve el mes sin cero inicial (1-12)

$estadoActivo = 1;
$estadoInactivo = 0;

