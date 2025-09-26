<h3>Historial de Turnos</h3>
<div class="table-responsive">
<table class="table table-bordered table-striped">
  <thead class="table-light">
    <tr>
      <th>ID</th><th>Turno</th><th>Cliente</th><th>Profesional</th><th>Acción</th><th>Fecha</th><th>Descripción</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($historial as $h): ?>
    <tr>
      <td><?= $h['id'] ?></td>
      <td>#<?= $h['id_turno'] ?> (<?= $h['fecha'] ?> <?= $h['hora'] ?>)</td>
      <td><?= htmlspecialchars($h['cliente']) ?></td>
      <td><?= htmlspecialchars($h['profesional']) ?></td>
      <td><?= $h['accion'] ?></td>
      <td><?= $h['fecha'] ?></td>
      <td><?= htmlspecialchars($h['descripcion']) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>

</table>
</div>
<?php if (!empty($f['rol_profesional'])): ?>
  <div class="alert alert-info py-1 px-2 d-inline-block mb-2">
    Mostrando historial del local: <strong><?= htmlspecialchars($f['rol_profesional']) ?></strong>
  </div>
<?php endif; ?>
