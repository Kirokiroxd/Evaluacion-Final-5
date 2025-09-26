<h3>Editar Turno #<?= $turno['id'] ?></h3>
<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<form method="post" action="<?= BASE_URL ?>turnos/actualizar/<?= $turno['id'] ?>" class="row g-3">
  <fieldset class="col-12">
    <legend>Cliente</legend>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Nombre</label>
        <input type="text" name="cliente_nombre" value="<?= htmlspecialchars($cliente['nombre']) ?>" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Documento</label>
        <input type="text" name="cliente_documento" value="<?= htmlspecialchars($cliente['documento']) ?>" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label">Teléfono</label>
        <input type="text" name="cliente_telefono" value="<?= htmlspecialchars($cliente['telefono']) ?>" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="cliente_email" value="<?= htmlspecialchars($cliente['email']) ?>" class="form-control">
      </div>
    </div>
  </fieldset>
  <fieldset class="col-12">
    <legend>Turno</legend>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Fecha</label>
        <input type="date" name="fecha" value="<?= $turno['fecha'] ?>" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Hora</label>
        <input type="time" name="hora" value="<?= $turno['hora'] ?>" class="form-control" required>
      </div>
      <div class="col-12">
        <label class="form-label">Observación</label>
        <textarea name="observacion" class="form-control"><?= htmlspecialchars($turno['observacion']) ?></textarea>
      </div>
    </div>
  </fieldset>
  <div class="col-12">
    <button type="submit" class="btn btn-primary">Actualizar</button>
  </div>
</form>
