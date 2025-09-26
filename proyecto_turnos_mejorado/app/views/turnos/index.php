<h3>Turnos</h3>

<div class="card mb-3">
  <div class="card-body">
    <form class="row g-2" method="get" action="<?= BASE_URL ?>turnos">
      <div class="col-12 col-md-2">
        <label class="form-label">Desde</label>
        <input type="date" name="fecha_desde" class="form-control" value="<?= htmlspecialchars($f['fecha_desde'] ?? '') ?>">
      </div>
      <div class="col-12 col-md-2">
        <label class="form-label">Hasta</label>
        <input type="date" name="fecha_hasta" class="form-control" value="<?= htmlspecialchars($f['fecha_hasta'] ?? '') ?>">
      </div>
      <div class="col-12 col-md-2">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-select">
          <?php $est = $f['estado'] ?? ''; ?>
          <option value="">(todos)</option>
          <option value="pendiente"  <?= $est==='pendiente'?'selected':'' ?>>pendiente</option>
          <option value="confirmado" <?= $est==='confirmado'?'selected':'' ?>>confirmado</option>
          <option value="cancelado"  <?= $est==='cancelado'?'selected':'' ?>>cancelado</option>
          <option value="completado" <?= $est==='completado'?'selected':'' ?>>completado</option>
        </select>
      </div>
      <div class="col-12 col-md-3">
        <label class="form-label">Profesional</label>
        <select name="id_usuario" class="form-select" <?= Auth::user()['rol']!=='admin'?'disabled':'' ?>>
          <option value="">(todos)</option>
          <?php 
            $sel = $f['id_usuario'] ?? '';
            foreach ($profesionales as $p): 
          ?>
            <option value="<?= $p['id'] ?>" <?= (string)$sel === (string)$p['id'] ? 'selected':'' ?>>
              <?= htmlspecialchars($p['nombre']) ?> (<?= $p['rol'] ?>)
            </option>
          <?php endforeach; ?>
        </select>
        <?php if (Auth::user()['rol']!=='admin'): ?>
          <!-- si se deshabilita el select, enviamos el valor real en hidden -->
          <input type="hidden" name="id_usuario" value="<?= Auth::user()['id'] ?>">
        <?php endif; ?>
      </div>
      <div class="col-12 col-md-3">
        <label class="form-label">Cliente</label>
        <input type="text" name="cliente" class="form-control" placeholder="Nombre, email o documento" value="<?= htmlspecialchars($f['cliente'] ?? '') ?>">
      </div>
      <div class="col-12 d-flex gap-2 mt-2">
        <button class="btn btn-primary">Filtrar</button>
        <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>turnos">Limpiar</a>
        <a href="<?= BASE_URL ?>turnos/create" class="btn btn-success ms-auto">+ Agendar Turno</a>
      </div>
    </form>
  </div>
</div>

<a href="<?= BASE_URL ?>turnos/agenda" class="btn btn-outline-primary"> Ver agenda semanal</a>

<div class="table-responsive">
<table class="table table-striped table-bordered align-middle">
  <thead class="table-light">
    <tr>
      <th>ID</th><th>Cliente</th><th>Profesional</th><th>Fecha</th><th>Hora</th><th>Estado</th><th>Obs</th><th>Acciones</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($turnos as $t): ?>
    <tr>
      <td><?= $t['id'] ?></td>
      <td><?= htmlspecialchars($t['cliente']) ?></td>
      <td><?= htmlspecialchars($t['profesional']) ?></td>
      <td><?= $t['fecha'] ?></td>
      <td><?= $t['hora'] ?></td>
      <td>
        <form class="d-flex gap-2" method="post" action="<?= BASE_URL ?>turnos/cambiar-estado/<?= $t['id'] ?>">
          <select name="estado" class="form-select form-select-sm">
            <option value="pendiente"  <?= $t['estado']=='pendiente'?'selected':'' ?>>pendiente</option>
            <option value="confirmado" <?= $t['estado']=='confirmado'?'selected':'' ?>>confirmado</option>
            <option value="cancelado"  <?= $t['estado']=='cancelado'?'selected':'' ?>>cancelado</option>
            <option value="completado" <?= $t['estado']=='completado'?'selected':'' ?>>completado</option>
          </select>
          <button type="submit" class="btn btn-primary btn-sm">Actualizar</button>
        </form>
      </td>
      <td><?= htmlspecialchars($t['observacion']) ?></td>
      <td>
        <a href="<?= BASE_URL ?>turnos/editar/<?= $t['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
        <form class="d-inline" method="post" action="<?= BASE_URL ?>turnos/eliminar/<?= $t['id'] ?>" onsubmit="return confirm('¿Eliminar?');">
          <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
