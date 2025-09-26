<h3>Editar Usuario</h3>
<form method="post" action="<?= BASE_URL ?>usuarios/actualizar/<?= $usuario['id'] ?>" class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Nombre</label>
    <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($usuario['nombre']) ?>" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($usuario['email']) ?>" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Nueva Password (opcional)</label>
    <input type="password" name="password" class="form-control">
  </div>
  <div class="col-md-6">
    <label class="form-label">Rol</label>
    <select name="rol" class="form-select">
      <option value="admin" <?= $usuario['rol']=='admin'?'selected':'' ?>>admin</option>
      <option value="profesor" <?= $usuario['rol']=='profesor'?'selected':'' ?>>profesor</option>
      <option value="psicologo" <?= $usuario['rol']=='psicologo'?'selected':'' ?>>psicologo</option>
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label">Local (id_local)</label>
    <input type="number" name="id_local" class="form-control" value="<?= $usuario['id_local'] ?>" required>
  </div>
  <div class="col-md-6">
    <label class="form-check">
      <input class="form-check-input" type="checkbox" name="activo" <?= $usuario['activo']?'checked':'' ?>> Activo
    </label>
  </div>
  <div class="col-12">
    <button type="submit" class="btn btn-primary">Actualizar</button>
  </div>
</form>
