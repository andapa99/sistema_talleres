<!-- models/estudiantes/editarEstudianteModel.php -->
<?php
require_once(__DIR__ . '/../../config/db.php');

class EditarEstudianteModel
{
  public static function buscarPorID($id)
  {
    global $pdo;
    // Trae también los datos del apoderado para mostrarlos en el formulario
    $stmt = $pdo->prepare("SELECT e.*, a.apoderado_dni, a.apoderado_nombre, a.apoderado_apellido, a.apoderado_telefono
        FROM tb_estudiante e
        LEFT JOIN tb_apoderado a ON e.apoderadoID = a.idApoderado
        WHERE e.idEstudiante = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public static function actualizar($id, $data, $file)
  {
    global $pdo;

    $nombre = strtoupper(trim($data['nombre']));
    $apellido = strtoupper(trim($data['apellido']));
    $telefono = trim($data['telefono']);
    $correo = trim($data['correo']);
    $direccion = strtoupper(trim($data['direccion']));
    $fechaNac = $data['fechaNac'];
    $foto = $data['foto_actual'] ?? '';

    // --- APODERADO ---
    $apoderado_dni      = strtoupper(trim($data['apoderado_dni'] ?? ''));
    $apoderado_nombre   = strtoupper(trim($data['apoderado_nombre'] ?? ''));
    $apoderado_apellido = strtoupper(trim($data['apoderado_apellido'] ?? ''));
    $apoderado_telefono = trim($data['apoderado_telefono'] ?? '');

    // VALIDACIONES
    if (!preg_match('/^[A-ZÁÉÍÓÚÑ\s]+$/u', $nombre) || !preg_match('/^[A-ZÁÉÍÓÚÑ\s]+$/u', $apellido)) {
      $_SESSION['mensaje'] = "El nombre y apellido solo deben contener letras.";
      $_SESSION['icono'] = "error";
      header("Location: ../../views/estudiantes/editar.php?id=$id");
      exit;
    }
    if (!empty($telefono) && !preg_match('/^\d{9}$/', $telefono)) {
      $_SESSION['mensaje'] = "El teléfono debe tener exactamente 9 dígitos.";
      $_SESSION['icono'] = "error";
      header("Location: ../../views/estudiantes/editar.php?id=$id");
      exit;
    }
    if (!empty($correo) && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
      $_SESSION['mensaje'] = "Correo electrónico no válido.";
      $_SESSION['icono'] = "error";
      header("Location: ../../views/estudiantes/editar.php?id=$id");
      exit;
    }
    if (empty($fechaNac)) {
      $_SESSION['mensaje'] = "Debe ingresar la fecha de nacimiento.";
      $_SESSION['icono'] = "error";
      header("Location: ../../views/estudiantes/editar.php?id=$id");
      exit;
    }

    // PROCESAR FOTO
    if (!empty($file['foto']['name'])) {
      $nombreArchivo = date('YmdHis') . '_' . $file['foto']['name'];
      $ext = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));
      $permitidos = ['jpg', 'jpeg', 'png', 'gif'];
      if (in_array($ext, $permitidos)) {
        $ruta = __DIR__ . '/../../public/img/fotoEstu/' . $nombreArchivo;
        move_uploaded_file($file['foto']['tmp_name'], $ruta);
        $foto = $nombreArchivo;
      }
    }

    // Obtener el apoderadoID actual del estudiante
    $stmt = $pdo->prepare("SELECT apoderadoID FROM tb_estudiante WHERE idEstudiante = ?");
    $stmt->execute([$id]);
    $apoderadoID = $stmt->fetchColumn();

    if ($apoderadoID) {
        // Solo actualiza el apoderado ya creado y asociado
        $stmt = $pdo->prepare("UPDATE tb_apoderado SET apoderado_dni=?, apoderado_nombre=?, apoderado_apellido=?, apoderado_telefono=? WHERE idApoderado=?");
        $stmt->execute([$apoderado_dni, $apoderado_nombre, $apoderado_apellido, $apoderado_telefono, $apoderadoID]);
    }

    // ACTUALIZAR ESTUDIANTE (incluye apoderadoID)
    $stmt = $pdo->prepare("UPDATE tb_estudiante 
        SET nombre=?, apellido=?, telefono=?, correo=?, direccion=?, fechaNac=?, foto=?, apoderadoID=?
        WHERE idEstudiante=?");
    return $stmt->execute([$nombre, $apellido, $telefono, $correo, $direccion, $fechaNac, $foto, $apoderadoID, $id]);
  }
}
