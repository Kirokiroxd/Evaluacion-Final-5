<h3>Usuarios</h3>
<p><a href="<?= BASE_URL ?>usuarios/crear" class="btn btn-success btn-sm">+ Crear Usuario</a></p>
<div class="table-responsive">
<table class="table table-bordered table-striped">
  <thead class="table-light">
    <tr>
      <th>ID</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Local</th><th>Activo</th><th>Acciones</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($usuarios as $u): ?>
    <tr>
      <td><?= $u['id'] ?></td>
      <td><?= htmlspecialchars($u['nombre']) ?></td>
      <td><?= htmlspecialchars($u['email']) ?></td>
      <td><?= $u['rol'] ?></td>
      <td><?= $u['id_local'] ?></td>
      <td><?= $u['activo'] ? 'Sí' : 'No' ?></td>
      <td>
        <a href="<?= BASE_URL ?>usuarios/editar/<?= $u['id'] ?>" class="btn btn-link">Editar</a>
        <form class="d-inline" method="post" action="<?= BASE_URL ?>usuarios/toggle/<?= $u['id'] ?>">
          <button type="submit" class="btn btn-<?= $u['activo'] ? 'warning' : 'success' ?> btn-sm">
            <?= $u['activo'] ? 'Desactivar' : 'Activar' ?>
          </button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
