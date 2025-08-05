<?php
include('../../../config/db.php');
include('../../../includes/auth.php');

// Obtener lista de talleres
$stmt = $pdo->query("SELECT
    bh.idBloque,
    t.idTaller,
    t.nombre   AS taller,
    bh.turno,
    bh.aula,
    /* agrupamos días que comparten la misma franja horaria */
    GROUP_CONCAT(
      CONCAT(
        grp.dias,' ',
        DATE_FORMAT(grp.horaInicio,'%H:%i'),
        '-',DATE_FORMAT(grp.horaFin,'%H:%i')
      )
      ORDER BY grp.horaInicio, grp.horaFin
      SEPARATOR ', '
    ) AS horarios
  FROM tb_bloque_horario bh
  JOIN tb_taller t ON t.idTaller = bh.tallerID
  LEFT JOIN (
    SELECT
      bloqueID,
      horaInicio,
      horaFin,
      GROUP_CONCAT(
        dia ORDER BY FIELD(
          dia,'Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo'
        ) SEPARATOR ', '
      ) AS dias
    FROM tb_dias_bloque
    GROUP BY bloqueID,horaInicio,horaFin
  ) AS grp ON grp.bloqueID = bh.idBloque
  GROUP BY bh.idBloque,t.idTaller,t.nombre,bh.turno,bh.aula
  ORDER BY t.nombre, FIELD(bh.turno,'Mañana','Tarde'), MIN(grp.horaInicio)
");
$bloques = $stmt->fetchAll(PDO::FETCH_ASSOC);

$talleres = $pdo->query("
  SELECT DISTINCT idTaller, nombre
  FROM tb_taller
  ORDER BY nombre
")->fetchAll(PDO::FETCH_ASSOC);

// Inicializar variables para evitar warnings
$tallerID = '';
$pension = '';
$matricula = '';
$fechaInicio = '';
$fechaTermino = '';
$bloqueID = '';

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $bloqueID = $_POST['bloqueID'] ?? '';
  $pension = $_POST['pension'] ?? '';
  $matricula = $_POST['matricula'] ?? '';
  $fechaInicio = $_POST['fechaInicio'] ?? '';
  $fechaTermino = $_POST['fechaTermino'] ?? '';

  if ($bloqueID && $pension && $matricula && $fechaInicio && $fechaTermino) {
    // Verificar si hay solapamiento de fechas para el mismo taller
    $stmt = $pdo->prepare("
  SELECT COUNT(*) FROM tb_tarifa 
  WHERE bloqueID = ?
  AND (
      fechaInicio <= ? AND fechaTermino >= ?
  )
");
    $stmt->execute([$bloqueID, $fechaTermino, $fechaInicio]);
    $existe = $stmt->fetchColumn();

    if ($existe > 0) {
      $error = "❌ Ya existe una tarifa para este taller en el rango de fechas seleccionado.";
    } else {
      $stmt = $pdo->prepare("INSERT INTO tb_tarifa (bloqueID, pension, matricula, fechaInicio, fechaTermino) VALUES (?, ?, ?, ?, ?)");
      $stmt->execute([$bloqueID, $pension, $matricula, $fechaInicio, $fechaTermino]);
      $_SESSION['mensaje'] = '✅ Tarifa registrada con éxito';
      $_SESSION['icono'] = 'success';
      header("Location: index.php");
      exit;

    }
  } else {
    $error = "Todos los campos son obligatorios.";
  }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <?php include('../../../includes/head.php') ?>
</head>

<body class="hold-transition layout-top-nav">
  <div class="wrapper">
    <?php include('../../../includes/navbar.php'); ?>
    <div class="content-wrapper">
      <div class="content-header">
        <div class="container">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0"><small>💵 Registrar Tarifa de Taller</small></h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#"></a></li>
                <li class="breadcrumb-item active">Llene los datos con cuidado</li>
              </ol>
            </div>

          </div>
        </div>
      </div>

      <div class="content">
        <div class="container">
          <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
          <?php endif; ?>
          <div class="card shadow p-4">
            <form method="POST" class="card p-4 shadow-sm bg-white border rounded-4 needs-validation" novalidate>
              <div class="mb-3">
                <label class="form-label">🧩 Taller</label>
                <select id="tallerSelect" class="form-select" required>
                  <option value="">-- Selecciona Taller --</option>
                  <?php foreach ($talleres as $t): ?>
                    <option value="<?= $t['idTaller'] ?>"><?= htmlspecialchars($t['nombre']) ?></option>
                  <?php endforeach; ?>
                </select>
                <div class="invalid-feedback">Debes elegir un taller.</div>
              </div>

              <!-- 2) Turno -->
              <div class="mb-3">
                <label class="form-label">⏳ Turno</label>
                <select id="turnoSelect" class="form-select" disabled required>
                  <option value="">-- Selecciona Turno --</option>
                </select>
                <div class="invalid-feedback">Debes elegir un turno.</div>
              </div>

              <!-- 3) Horario (bloque) -->
              <div class="mb-3">
                <label class="form-label">🕒 Horario / Aula</label>
                <select id="bloqueSelect" name="bloqueID" class="form-select" disabled required>
                  <option value="">-- Selecciona Horario --</option>
                </select>
                <div class="invalid-feedback">Debes elegir un horario.</div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">💰 Matrícula (S/)</label>
                  <input type="number" name="matricula" class="form-control" step="0.01" min="0"
                    value="<?= htmlspecialchars($matricula) ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label">💵 Pensión mensual (S/)</label>
                  <input type="number" name="pension" class="form-control" step="0.01" min="0"
                    value="<?= htmlspecialchars($pension) ?>" required>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">📅 Fecha de inicio</label>
                  <input type="date" name="fechaInicio" id="fechaInicio" class="form-control"
                    value="<?= htmlspecialchars($fechaInicio) ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label">📅 Fecha de término</label>
                  <input type="date" name="fechaTermino" id="fechaTermino" class="form-control"
                    value="<?= htmlspecialchars($fechaTermino) ?>" readonly required>
                </div>
              </div>

              <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary w-50">Registrar Tarifa</button>
                <a href="<?= APP_URL ?>/views/talleres/tarifas/" class="btn btn-secondary w-25">Cancelar</a>
              </div>
            </form>
          </div>

        </div>
      </div>
    </div>

    <?php include('../../../includes/copy.php'); ?>
  </div>

  <?php include('../../../includes/footer.php'); ?>

<script>
  // 1) Hacemos available en JS el array de bloques
  const bloques = <?= json_encode($bloques, JSON_HEX_TAG) ?>;
  const tallerSel = document.getElementById('tallerSelect');
  const turnoSel  = document.getElementById('turnoSelect');
  const bloqueSel = document.getElementById('bloqueSelect');

  // Al cambiar taller → populamos turnos únicos
  tallerSel.addEventListener('change', ()=>{
    const idT = tallerSel.value;
    // extraemos turnos únicos para ese taller
    const turnos = Array.from(new Set(
      bloques
        .filter(b=> b.idTaller == idT)
        .map(b=> b.turno)
    ));
    // reconstruir select de turnos
    turnoSel.innerHTML = '<option value="">-- Selecciona Turno --</option>';
    turnos.forEach(t=> {
      const o = document.createElement('option');
      o.value = o.textContent = t;
      turnoSel.append(o);
    });
    turnoSel.disabled = !turnos.length;
    // limpiamos bloque/hora
    bloqueSel.innerHTML = '<option value="">-- Selecciona Horario --</option>';
    bloqueSel.disabled = true;
  });

  // Al cambiar turno → populamos horarios (bloques)
  turnoSel.addEventListener('change', ()=>{
    const idT   = tallerSel.value;
    const turno = turnoSel.value;
    const opts  = bloques.filter(b=> b.idTaller == idT && b.turno === turno);
    bloqueSel.innerHTML = '<option value="">-- Selecciona Horario --</option>';
    opts.forEach(b=> {
      const o = document.createElement('option');
      o.value = b.idBloque;
      // mostramos horarios + aula
      o.textContent = `${b.horarios} | Aula: ${b.aula}`;
      bloqueSel.append(o);
    });
    bloqueSel.disabled = !opts.length;
  });

  // Si recargas con un bloque ya seleccionado (p.ej. en error), disparar los cambios
  window.addEventListener('DOMContentLoaded', ()=>{
    if (tallerSel.value) tallerSel.dispatchEvent(new Event('change'));
    if (turnoSel.value)  turnoSel.dispatchEvent(new Event('change'));
  });
</script>

  <!-- Script para calcular fecha de término -->
  <script>
    let duracionMeses = 0;

    // Al cambiar el select de bloque:
    document.querySelector('select[name="bloqueID"]')
      .addEventListener('change', function () {
        const idBloque = this.value;
        if (!idBloque) {
          duracionMeses = 0;
          mostrarDuracion();
          document.querySelector('#fechaTermino').value = '';
          return;
        }

        fetch(`<?= APP_URL ?>/controllers/tarifas/duracion.php?id=${idBloque}`)
          .then(res => {
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            return res.json();
          })
          .then(json => {
            if (json.error) throw new Error(json.error);
            duracionMeses = parseInt(json.duracion, 10) || 0;
            mostrarDuracion();
            calcularFechaFin();
          })
          .catch(err => {
            console.error('No pude obtener la duración:', err);
            // Opcional: mostrar un Swal.fire aquí
          });
      });

    // Al cambiar la fecha de inicio:
    document.querySelector('#fechaInicio')
      .addEventListener('change', calcularFechaFin);

    function calcularFechaFin() {
      const inicioVal = document.querySelector('#fechaInicio').value;
      if (!inicioVal || duracionMeses <= 0) return;
      const d = new Date(inicioVal);
      d.setMonth(d.getMonth() + duracionMeses);
      const yyyy = d.getFullYear();
      const mm = String(d.getMonth() + 1).padStart(2, '0');
      const dd = String(d.getDate()).padStart(2, '0');
      document.querySelector('#fechaTermino').value = `${yyyy}-${mm}-${dd}`;
    }

    function mostrarDuracion() {
      const msg = duracionMeses > 0
        ? `⏳ Duración: ${duracionMeses} mes(es)`
        : '';
      let div = document.getElementById('duracionMsg');
      if (!div) {
        div = document.createElement('div');
        div.id = 'duracionMsg';
        div.className = 'text-muted mb-2 ms-1';
        document.querySelector('select[name="bloqueID"]')
          .parentNode.appendChild(div);
      }
      div.textContent = msg;
    }

    // Si ya venía un bloque seleccionado al cargar:
    window.addEventListener('DOMContentLoaded', () => {
      const sel = document.querySelector('select[name="bloqueID"]');
      if (sel.value) sel.dispatchEvent(new Event('change'));
    });
  </script>


</body>

</html>