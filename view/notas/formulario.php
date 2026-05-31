<?php

require_once '../../model/Notas.php';

$nota = new Notas();

$data = [
    'id_nota' => '',
    'id_alumno' => '',
    'materia' => '',
    'nota1' => '',
    'nota2' => '',
    'nota3' => '',
    'npromedio' => ''
];

if (isset($_GET['id'])) {
    $data = $nota->obtenerPorId($_GET['id']) ?? $data;
}

$alumnos = $nota->obtenerTodos();

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro de Notas</title>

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

    .form-control {
      height: 46px;
      border-radius: 0.375rem;
      padding-left: 2.5rem;
      background-color: #ffffff;
      border: 1.5px solid var(--borde-input);
      color: var(--texto-oscuro);
    }

    .form-control:focus, .form-select:focus {
      border-color: var(--dorado-acento);
      box-shadow: 0 0 0 4px rgba(189, 155, 99, 0.15);
      outline: none;
    }

    .form-select {
      height: 46px;
      border-radius: 0.375rem;
      padding-left: 2.5rem;
      background-color: #ffffff;
      border: 1.5px solid var(--borde-input);
      color: var(--texto-oscuro);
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

    .table td, .table th {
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
      <i class="bi bi-person-plus-fill"></i>
      <?= isset($_GET['id']) ? 'Editar Nota' : 'Registro de Calificaciones' ?>
    </h4>

    <form action="/escolastico/controller/NotasController.php" method="POST">

      <div class="row">

        <div class="col-md-4">
          <div class="form-group">
            <i class="bi bi-hash"></i>
            <input 
              type="number" 
              class="form-control" 
              id="id_alumno" 
              name="id_alumno" 
              placeholder="Código del alumno"
              value="<?= htmlspecialchars($data['id_alumno'] ?? '') ?>"
              required>
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group">
            <i class="bi bi-book"></i>
            <input 
              type="text" 
              class="form-control" 
              id="materia" 
              name="materia" 
              placeholder="Materia / Asignatura"
              value="<?= htmlspecialchars($data['materia'] ?? '') ?>"
              required>
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group">
            <i class="bi bi-file-earmark-font"></i>
            <input 
              type="number" 
              step="0.01"
              class="form-control" 
              id="nota1" 
              name="nota1" 
              placeholder="Nota 1"
              value="<?= htmlspecialchars($data['nota1'] ?? '') ?>"
              required>
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group">
            <i class="bi bi-file-earmark-font"></i>
            <input 
              type="number" 
              step="0.01"
              class="form-control" 
              id="nota2" 
              name="nota2" 
              placeholder="Nota 2"
              value="<?= htmlspecialchars($data['nota2'] ?? '') ?>"
              required>
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group">
            <i class="bi bi-file-earmark-font"></i>
            <input 
              type="number" 
              step="0.01"
              class="form-control" 
              id="nota3" 
              name="nota3" 
              placeholder="Nota 3"
              value="<?= htmlspecialchars($data['nota3'] ?? '') ?>"
              required>
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group">
            <i class="bi bi-calculator"></i>
            <input 
              type="number" 
              step="0.01"
              class="form-control" 
              id="npromedio" 
              name="npromedio" 
              placeholder="Promedio (Automático)"
              value="<?= htmlspecialchars($data['npromedio'] ?? '') ?>"
              readonly>
          </div>
        </div>

      </div>

      <?php if (isset($_GET['id'])): ?>
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="id_nota" value="<?= htmlspecialchars($data['id_nota'] ?? '') ?>">
      <?php endif; ?>

      <div class="d-flex gap-2 mt-2">

        <button type="submit" class="btn-save">
          <i class="bi bi-save me-2"></i>
          <?= isset($_GET['id']) ? 'Actualizar Nota' : 'Guardar Calificaciones' ?>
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
      Registro General de Notas
    </h4>

    <div class="table-responsive">

      <table class="table table-hover align-middle">

        <thead>
          <tr>
            <th>ID Nota</th>
            <th>Alumno</th>
            <th>Materia</th>
            <th class="text-center">Nota 1</th>
            <th class="text-center">Nota 2</th>
            <th class="text-center">Nota 3</th>
            <th class="text-center">Promedio</th>
            <th class="text-center">Estado</th>
            <th class="text-center">Acciones</th>
          </tr>
        </thead>

        <tbody>

          <?php if (isset($alumnos) && is_array($alumnos)): ?>
            <?php foreach ($alumnos as $n): ?>

              <tr>
                <td><?= htmlspecialchars($n['id_nota']) ?></td>
                <td>
                  <strong><?= htmlspecialchars($n['id_alumno']) ?></strong> - 
                  <?= htmlspecialchars($n['nombres'] . ' ' . $n['apellidos']) ?>
                </td>
                <td><?= htmlspecialchars($n['materia']) ?></td>
                <td class="text-center"><?= htmlspecialchars($n['nota1']) ?></td>
                <td class="text-center"><?= htmlspecialchars($n['nota2']) ?></td>
                <td class="text-center"><?= htmlspecialchars($n['nota3']) ?></td>
                <td class="text-center"><strong><?= htmlspecialchars(number_format($n['npromedio'], 2)) ?></strong></td>

                <td class="text-center">
                  <?php if ($n['npromedio'] >= 10.5): ?>
                    <span class="badge-aprobado">Aprobado</span>
                  <?php else: ?>
                    <span class="badge-reprobado">Reprobado</span>
                  <?php endif; ?>
                </td>

                <td class="text-center">

                  <a 
                    href="formulario.php?id=<?= $n['id_nota'] ?>" 
                    class="action-btn edit-btn" 
                    title="Editar">
                    <i class="bi bi-pencil-square"></i>
                  </a>

                  <a 
                    href="/escolastico/controller/NotasController.php?eliminar=<?= $n['id_nota'] ?>" 
                    class="action-btn delete-btn" 
                    title="Eliminar"
                    onclick="return confirm('¿Está seguro de eliminar esta calificación?');">
                    <i class="bi bi-trash-fill"></i>
                  </a>

                </td>
              </tr>

            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="9" class="text-center text-muted">No hay registros de notas disponibles.</td>
            </tr>
          <?php endif; ?>

        </tbody>

      </table>

    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  const notasInputs = ['nota1', 'nota2', 'nota3'].map((id) => document.getElementById(id));
  const promedioInput = document.getElementById('npromedio');

  function actualizarPromedio() {
    const valores = notasInputs.map((input) => Number(input.value || 0));
    const hayValores = notasInputs.some((input) => input.value !== '');

    if (!hayValores) {
      promedioInput.value = '';
      return;
    }

    const promedio = valores.reduce((total, valor) => total + valor, 0) / notasInputs.length;
    promedioInput.value = promedio.toFixed(2);
  }

  notasInputs.forEach((input) => {
    input.addEventListener('input', actualizarPromedio);
  });

  actualizarPromedio();
</script>

</body>
</html>
