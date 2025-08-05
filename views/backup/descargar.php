<?php
$host = 'localhost';
$db = 'sis_talleres';
$user = 'root';
$pass = '';
$mysqldump = 'C:/xampp/mysql/bin/mysqldump.exe';

$backupFile = "backup_" . date('Y-m-d_H-i-s') . ".sql";
$rutaCompleta = __DIR__ . "/" . $backupFile;

$command = "\"$mysqldump\" --user=\"$user\" --password=\"$pass\" --host=\"$host\" $db > \"$rutaCompleta\"";
system($command, $return_var);

if ($return_var === 0 && file_exists($rutaCompleta)) {
    header('Content-Description: File Transfer');
    header('Content-Type: application/sql');
    header('Content-Disposition: attachment; filename="' . basename($rutaCompleta) . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($rutaCompleta));
    flush();
    readfile($rutaCompleta);
    unlink($rutaCompleta);
    exit;
} else {
    echo "Error al crear el backup. Código de retorno: $return_var";
}
