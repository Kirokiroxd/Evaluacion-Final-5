<?php
// Helpers de fechas
$days = ['Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo'];
$dates = [];
for ($i=0; $i<7; $i++) {
  $dates[$i+1] = date('Y-m-d', strtotime("+$i day", strtotime($monday)));
}
$prev = date('Y-m-d', strtotime("-7 days", strtotime($monday)));
$next = date('Y-m-d', strtotime("+7 days", strtotime($monday)));
?>

<h3 class="mb-3">Agenda semanal <small class="text-muted">(<?= htmlspecialchars($monday) ?> → <?= htmlspecialchars($sunday) ?>)</small></h3>

<div class="d-flex gap-2 mb-3">
  <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>turnos/agenda?start=<?= $prev ?>">⟵ Semana anterior</a>
  <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>turnos/agenda?start=<?= date('Y-m-d') ?>">Esta semana</a>
  <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>turnos/agenda?start=<?= $next ?>">Semana siguiente ⟶</a>
  <a class="btn btn-success ms-auto" href="<?= BASE_URL ?>turnos/create">+ Agendar turno</a>
</div>

<!-- Filtros -->
<div class="card mb-3">
  <div class="card-body">
    <form class="row g-2" method="get" action="<?= BASE_URL ?>turnos/agenda">
      <input type="hidden" name="start" value="<?= htmlspecialchars($monday) ?>">
      <div class="col-12 col-md-2">
        <label class="form-label">Estado</label>
        <?php $est = $f['estado'] ?? ''; ?>
        <select name="estado" class="form-select">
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
          <?php $sel = $f['id_usuario'] ?? ''; foreach ($profesionales as $p): ?>
            <option value="<?= $p['id'] ?>" <?= (string)$sel===(string)$p['id']?'selected':'' ?>>
              <?= htmlspecialchars($p['nombre']) ?> (<?= $p['rol'] ?>)
            </option>
          <?php endforeach; ?>
        </select>
        <?php if (Auth::user()['rol']!=='admin'): ?>
          <input type="hidden" name="id_usuario" value="<?= Auth::user()['id'] ?>">
        <?php endif; ?>
      </div>
      <div class="col-12 col-md-3">
        <label class="form-label">Cliente</label>
        <input type="text" name="cliente" class="form-control" value="<?= htmlspecialchars($f['cliente'] ?? '') ?>">
      </div>
      <div class="col-12 col-md-4 d-flex align-items-end gap-2">
        <button class="btn btn-primary">Aplicar</button>
        <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>turnos/agenda?start=<?= htmlspecialchars($monday) ?>">Limpiar</a>
      </div>
    </form>
  </div>
</div>

<!-- Leyenda -->
<div class="d-flex gap-2 mb-2 small">
  <span class="badge bg-warning text-dark">pendiente</span>
  <span class="badge bg-success">confirmado</span>
  <span class="badge bg-danger">cancelado</span>
  <span class="badge bg-secondary">completado</span>
</div>

<div class="table-responsive">
<table class="table table-bordered align-middle text-center" style="min-width: 960px;">
  <thead class="table-light">
    <tr>
      <th style="width: 90px;">Hora</th>
      <?php for ($d=1; $d<=7; $d++): ?>
        <th>
          <div><?= $days[$d-1] ?></div>
          <small class="text-muted"><?= $dates[$d] ?></small>
        </th>
      <?php endfor; ?>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($slots as $h): ?>
      <tr>
        <td class="text-nowrap"><strong><?= $h ?></strong></td>
        <?php for ($d=1; $d<=7; $d++): ?>
          <td style="vertical-align: top;">
            <?php if (!empty($agenda[$h][$d])): ?>
              <?php foreach ($agenda[$h][$d] as $t): 
                $cls = $t['estado']=='pendiente'  ? 'bg-warning' :
                       ($t['estado']=='confirmado' ? 'bg-success text-white' :
                       ($t['estado']=='cancelado'  ? 'bg-danger text-white' :
                                                     'bg-secondary text-white'));
              ?>
                <div class="p-2 mb-2 rounded <?= $cls ?>" style="font-size:.9rem;">
                  <div class="fw-semibold"><?= htmlspecialchars($t['cliente']) ?></div>
                  <div class="small"><?= htmlspecialchars($t['profesional']) ?></div>
                  <div class="small"><?= substr($t['hora'],0,5) ?> • <?= htmlspecialchars($t['estado']) ?></div>
                  <div class="mt-1 d-flex justify-content-center gap-1">
                    <a class="btn btn-light btn-sm" href="<?= BASE_URL ?>turnos/editar/<?= $t['id'] ?>">Editar</a>
                    <form class="d-inline" method="post" action="<?= BASE_URL ?>turnos/eliminar/<?= $t['id'] ?>" onsubmit="return confirm('¿Eliminar turno?')">
                      <button class="btn btn-dark btn-sm">Eliminar</button>
                    </form>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </td>
        <?php endfor; ?>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>
