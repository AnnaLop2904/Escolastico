<?php

require_once '../../model/Asistencia.php';
require_once '../../model/Alumno.php';

$asistencia = new Asistencia();
$alumno = new Alumno();

$data = [
    'id_asistencia' => '',
    'materia' => '',
    'creditos' => '',
    'horas_credito' => '',
    'numero_faltas' => '',
    'horas_faltas' => '',
    'porcentaje_asistencia' => '',
    'porcentaje_inasistencia' => '',
    'id_alumno' => ''
];

if (isset($_GET['id'])) {
    $data = $asistencia->obtenerPorId($_GET['id']) ?? $data;
}

$asistencias = $asistencia->obtenerTodos();
$alumnos = $alumno->obtenerTodos();

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro de Asistencias</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    :root {
      --bg-principal: #f4eee1;
      --bg-card: #fcfaf2;
      --texto-oscuro: #231f20;
      --borde-elegante: #e5dec9;
      --borde-input: #231f20;
      --dorado-acento: #bd9b63;
      --btn-guardar: #231f20;
      --btn-limpiar: #fcfaf2;
    }

    body {
      background-color: var(--bg-principal);
      font-family: 'Segoe UI', sans-serif;
      color: var(--texto-oscuro);
      padding: 3rem 1rem;
    }

    .main-container {
      max-width: 1100px;
      margin: auto;
    }

    .card-custom {
      background-color: var(--bg-card);
      border-radius: 16px;
      border: 1px solid var(--borde-elegante);
      box-shadow: 0 10px 30px rgba(35, 31, 32, 0.03);
      padding: 2rem;
      margin-bottom: 2rem;
    }

    .title {
      text-align: center;
      margin-bottom: 2rem;
      font-weight: 600;
      color: var(--texto-oscuro);
    }

    .form-control,
    .form-select {
      height: 46px;
      border-radius: 0.375rem;
      padding-left: 2.5rem;
      background-color: #ffffff;
      border: 1.5px solid var(--borde-input);
      color: var(--texto-oscuro);
    }

    .form-control:focus,
    .form-select:focus {
      border-color: var(--dorado-acento);
      box-shadow: 0 0 0 4px rgba(189, 155, 99, 0.15);
      outline: none;
    }

    .form-group {
      position: relative;
      margin-bottom: 1.5rem;
    }

    .form-group i {
      position: absolute;
      top: 50%;
      left: 0.75rem;
      transform: translateY(-50%);
      color: var(--texto-oscuro);
      z-index: 2;
    }

    .btn-save {
      background-color: var(--btn-guardar);
      border: 1.5px solid var(--btn-guardar);
      color: white;
      font-weight: 500;
      padding: 0.75rem;
      width: 100%;
      border-radius: 0.375rem;
    }

    .btn-save:hover {
      background-color: #3d3638;
      border-color: #3d3638;
    }

    .btn-clear {
      width: 100%;
      font-weight: 500;
      border-radius: 0.375rem;
      padding: 0.75rem;
      background-color: var(--btn-limpiar);
      border: 1.5px solid var(--borde-input);
      color: var(--texto-oscuro);
    }

    .btn-clear:hover {
      background-color: #f1ebd9;
    }

    .table-responsive {
      border-radius: 12px;
      overflow: hidden;
      border: 1px solid var(--borde-elegante);
    }

    .table {
      margin-bottom: 0;
      background-color: #ffffff;
    }

    .table thead th {
      background-color: var(--btn-guardar);
      color: white;
      font-weight: 500;
      border: none;
    }

    .table td,
    .table th {
      vertical-align: middle;
      color: var(--texto-oscuro);
      border-bottom: 1px solid var(--borde-elegante);
    }

    .table-hover tbody tr:hover {
      background-color: #fbf9f3;
    }

    .badge-aprobado {
      border: 1.5px solid var(--dorado-acento);
      color: var(--dorado-acento);
      background-color: transparent;
      padding: 0.35rem 0.65rem;
      border-radius: 0.375rem;
      font-size: 0.85rem;
    }

    .badge-reprobado {
      border: 1.5px solid var(--texto-oscuro);
      color: var(--texto-oscuro);
      background-color: transparent;
      padding: 0.35rem 0.65rem;
      border-radius: 0.375rem;
      font-size: 0.85rem;
    }

    .action-btn {
      border: none;
      background: transparent;
      font-size: 1.2rem;
      margin: 0 0.25rem;
      text-decoration: none;
    }

    .edit-btn {
      color: var(--dorado-acento);
    }

    .delete-btn {
      color: #8c2d2d;
    }

  </style>
</head>

<body>

<div class="main-container">

  <div class="card-custom">

    <h4 class="title">
      <i class="bi bi-calendar-check-fill"></i>
      <?= isset($_GET['id']) ? 'Editar Asistencia' : 'Registro de Asistencia' ?>
    </h4>

    <form action="/escolastico/controller/AsistenciaController.php" method="POST" onsubmit="calcularAsistencia()">

      <input type="hidden" name="id_asistencia" value="<?= htmlspecialchars($data['id_asistencia'] ?? '') ?>">

      <?php if ($data['id_asistencia'] != ''): ?>
        <input type="hidden" name="accion" value="editar">
      <?php endif; ?>

      <div class="row">

        <div class="col-md-4">
          <div class="form-group">
            <i class="bi bi-book"></i>
            <input
              type="text"
              name="materia"
              class="form-control"
              placeholder="Materia / Asignatura"
              value="<?= htmlspecialchars($data['materia'] ?? '') ?>"
              required>
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group">
            <i class="bi bi-person-fill"></i>
            <select name="id_alumno" class="form-select" required>
              <option value="">Seleccione alumno</option>
              <?php foreach ($alumnos as $a): ?>
                <option
                  value="<?= htmlspecialchars($a['id_alumno']) ?>"
                  <?= $data['id_alumno'] == $a['id_alumno'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($a['nombres'] . ' ' . $a['apellidos']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group">
            <i class="bi bi-award"></i>
            <input
              type="number"
              id="creditos"
              name="creditos"
              class="form-control"
              placeholder="Créditos"
              value="<?= htmlspecialchars($data['creditos'] ?? '') ?>"
              oninput="calcularAsistencia()"
              required>
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group">
            <i class="bi bi-calendar-x"></i>
            <input
              type="number"
              id="numero_faltas"
              name="numero_faltas"
              class="form-control"
              placeholder="Número de faltas"
              value="<?= htmlspecialchars($data['numero_faltas'] ?? '') ?>"
              oninput="calcularAsistencia()"
              required>
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group">
            <i class="bi bi-clock-history"></i>
            <input
              type="text"
              id="horas_credito"
              name="horas_credito"
              class="form-control"
              placeholder="Horas crédito"
              value="<?= htmlspecialchars($data['horas_credito'] ?? '') ?>"
              readonly>
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group">
            <i class="bi bi-hourglass-split"></i>
            <input
              type="text"
              id="horas_faltas"
              name="horas_faltas"
              class="form-control"
              placeholder="Horas faltas"
              value="<?= htmlspecialchars($data['horas_faltas'] ?? '') ?>"
              readonly>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <i class="bi bi-graph-up-arrow"></i>
            <input
              type="text"
              id="porcentaje_asistencia"
              name="porcentaje_asistencia"
              class="form-control"
              placeholder="% Asistencia"
              value="<?= htmlspecialchars($data['porcentaje_asistencia'] ?? '') ?>"
              readonly>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <i class="bi bi-graph-down-arrow"></i>
            <input
              type="text"
              id="porcentaje_inasistencia"
              name="porcentaje_inasistencia"
              class="form-control"
              placeholder="% Inasistencia"
              value="<?= htmlspecialchars($data['porcentaje_inasistencia'] ?? '') ?>"
              readonly>
          </div>
        </div>

      </div>

      <div class="d-flex gap-2 mt-2">
        <button type="submit" class="btn-save">
          <i class="bi bi-save me-2"></i>
          <?= isset($_GET['id']) ? 'Actualizar Asistencia' : 'Guardar Asistencia' ?>
        </button>

        <a href="formulario.php" class="btn btn-outline-secondary btn-clear">
          <i class="bi bi-x-circle me-2"></i>
          Limpiar
        </a>
      </div>

    </form>
  </div>

  <div class="card-custom">

    <h4 class="title">
      <i class="bi bi-table"></i>
      Registro General de Asistencias
    </h4>

    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Alumno</th>
            <th>Materia</th>
            <th class="text-center">% Asistencia</th>
            <th class="text-center">% Inasistencia</th>
            <th class="text-center">Estado</th>
            <th class="text-center">Acciones</th>
          </tr>
        </thead>

        <tbody>
          <?php if (isset($asistencias) && is_array($asistencias)): ?>
            <?php foreach ($asistencias as $a): ?>
              <tr>
                <td><?= htmlspecialchars($a['id_asistencia']) ?></td>
                <td><?= htmlspecialchars($a['nombres'] . ' ' . $a['apellidos']) ?></td>
                <td><?= htmlspecialchars($a['materia']) ?></td>
                <td class="text-center"><strong><?= htmlspecialchars($a['porcentaje_asistencia']) ?> %</strong></td>
                <td class="text-center"><?= htmlspecialchars($a['porcentaje_inasistencia']) ?> %</td>
                <td class="text-center">
                  <?php if ($a['porcentaje_asistencia'] >= 70): ?>
                    <span class="badge-aprobado">Regular</span>
                  <?php else: ?>
                    <span class="badge-reprobado">En riesgo</span>
                  <?php endif; ?>
                </td>
                <td class="text-center">
                  <a href="formulario.php?id=<?= htmlspecialchars($a['id_asistencia']) ?>" class="action-btn edit-btn" title="Editar">
                    <i class="bi bi-pencil-square"></i>
                  </a>

                  <a
                    href="/escolastico/controller/AsistenciaController.php?eliminar=<?= htmlspecialchars($a['id_asistencia']) ?>"
                    class="action-btn delete-btn"
                    title="Eliminar"
                    onclick="return confirm('¿Está seguro de eliminar este registro de asistencia?');">
                    <i class="bi bi-trash-fill"></i>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="7" class="text-center text-muted">No hay registros de asistencia disponibles.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  function calcularAsistencia() {
    const creditos = Number(document.getElementById('creditos').value || 0);
    const faltas = Number(document.getElementById('numero_faltas').value || 0);
    const horasCredito = creditos * 20;
    const horasFaltas = faltas * 2;
    const porcentajeInasistencia = horasCredito > 0 ? (horasFaltas * 100) / horasCredito : 0;
    const porcentajeAsistencia = Math.max(0, 100 - porcentajeInasistencia);

    document.getElementById('horas_credito').value = horasCredito || '';
    document.getElementById('horas_faltas').value = horasFaltas || '';
    document.getElementById('porcentaje_asistencia').value = creditos ? porcentajeAsistencia.toFixed(2) : '';
    document.getElementById('porcentaje_inasistencia').value = creditos ? porcentajeInasistencia.toFixed(2) : '';
  }

  document.addEventListener('DOMContentLoaded', calcularAsistencia);
</script>

</body>
</html>
