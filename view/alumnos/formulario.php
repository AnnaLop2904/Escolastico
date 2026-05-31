
<?php

require_once '../../model/Alumno.php';

$alumno = new Alumno();

$data = [
    'id_alumno' => '',
    'nombres' => '',
    'apellidos' => '',
    'correo' => '',
    'telefono' => '',
    'estado' => ''
];

if (isset($_GET['id'])) {
    $data = $alumno->obtenerPorId($_GET['id']) ?? $data;
}

$alumnos = $alumno->obtenerTodos();

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Alumnos</title>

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

    .badge-activo {
      border: 1.5px solid var(--dorado-acento);
      color: var(--dorado-acento);
      background-color: transparent;
      padding: 0.35rem 0.65rem;
      border-radius: 0.375rem;
      font-size: 0.85rem;
    }

    .badge-inactivo {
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
        <?= isset($_GET['id']) ? 'Editar Alumno' : 'Registro de Alumno' ?>
      </h4>

      <form action="/escolastico/controller/AlumnoController.php" method="POST">

        <?php if (isset($_GET['id'])): ?>
          <input type="hidden" name="accion" value="editar">
        <?php endif; ?>

        <div class="row">

          <div class="col-md-4">
            <div class="form-group">
              <i class="bi bi-hash"></i>
              <input 
                type="text" 
                class="form-control" 
                id="id_alumno" 
                name="id_alumno" 
                placeholder="Código del alumno"
                value="<?= htmlspecialchars($data['id_alumno']) ?>"
                <?= isset($_GET['id']) ? 'readonly' : '' ?>
                required>
            </div>
          </div>

          <div class="col-md-4">
            <div class="form-group">
              <i class="bi bi-person-fill"></i>
              <input 
                type="text" 
                class="form-control" 
                id="nombres" 
                name="nombres" 
                placeholder="Nombres"
                value="<?= htmlspecialchars($data['nombres']) ?>"
                required>
            </div>
          </div>

          <div class="col-md-4">
            <div class="form-group">
              <i class="bi bi-person-lines-fill"></i>
              <input 
                type="text" 
                class="form-control" 
                id="apellidos" 
                name="apellidos" 
                placeholder="Apellidos"
                value="<?= htmlspecialchars($data['apellidos']) ?>"
                required>
            </div>
          </div>

          <div class="col-md-4">
            <div class="form-group">
              <i class="bi bi-envelope-fill"></i>
              <input 
                type="email" 
                class="form-control" 
                id="correo" 
                name="correo" 
                placeholder="Correo electrónico"
                value="<?= htmlspecialchars($data['correo']) ?>"
                required>
            </div>
          </div>

          <div class="col-md-4">
            <div class="form-group">
              <i class="bi bi-telephone-fill"></i>
              <input 
                type="text" 
                class="form-control" 
                id="telefono" 
                name="telefono" 
                placeholder="Teléfono"
                value="<?= htmlspecialchars($data['telefono']) ?>">
            </div>
          </div>

          <div class="col-md-4">
            <div class="form-group">
              <i class="bi bi-toggle-on"></i>
              <select 
                class="form-select" 
                id="estado" 
                name="estado"
                required>
                <option value="">Seleccione estado</option>
                <option value="ACTIVO" <?= $data['estado'] === 'ACTIVO' ? 'selected' : '' ?>>Activo</option>
                <option value="INACTIVO" <?= $data['estado'] === 'INACTIVO' ? 'selected' : '' ?>>Inactivo</option>
              </select>
            </div>
          </div>

        </div>

        <div class="d-flex gap-2 mt-2">
          <button type="submit" class="btn-save">
            <i class="bi bi-save me-2"></i>
            Guardar Alumno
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
        Lista de Alumnos
      </h4>

      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>ID Alumno</th>
              <th>Nombres</th>
              <th>Apellidos</th>
              <th>Correo</th>
              <th>Teléfono</th>
              <th>Estado</th>
              <th class="text-center">Acciones</th>
            </tr>
          </thead>

          <tbody>
            <?php foreach ($alumnos as $a): ?>
              <tr>
                <td><?= htmlspecialchars($a['id_alumno']) ?></td>
                <td><?= htmlspecialchars($a['nombres']) ?></td>
                <td><?= htmlspecialchars($a['apellidos']) ?></td>
                <td><?= htmlspecialchars($a['correo']) ?></td>
                <td><?= htmlspecialchars($a['telefono']) ?></td>
                <td>
                  <?php if ($a['estado'] === 'ACTIVO'): ?>
                    <span class="badge-activo">Activo</span>
                  <?php else: ?>
                    <span class="badge-inactivo">Inactivo</span>
                  <?php endif; ?>
                </td>
                <td class="text-center">
                  <a href="formulario.php?id=<?= $a['id_alumno'] ?>" class="action-btn edit-btn" title="Editar">
                    <i class="bi bi-pencil-square"></i>
                  </a>
                  <a href="/escolastico/controller/AlumnoController.php?eliminar=<?= $a['id_alumno'] ?>" class="action-btn delete-btn" title="Eliminar" onclick="return confirm('¿Estás seguro de eliminar este alumno?')">
                    <i class="bi bi-trash-fill"></i>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>

        </table>
      </div>
    </div>

  </div>

</body>
</html>
