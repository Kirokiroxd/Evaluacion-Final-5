<h3>Crear Usuario</h3>
<form method="post" action="<?= BASE_URL ?>usuarios" class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Nombre</label>
    <input type="text" name="nombre" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Password</label>
    <input type="password" name="password" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Rol</label>
    <select name="rol" class="form-select">
      <option value="admin">admin</option>
      <option value="profesor">profesor</option>
      <option value="psicologo">psicologo</option>
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label">Local (id_local)</label>
    <input type="number" name="id_local" class="form-control" value="1" required>
  </div>
  <div class="col-md-6">
    <label class="form-check">
      <input class="form-check-input" type="checkbox" name="activo" checked> Activo
    </label>
  </div>
  <div class="col-12">
    <button type="submit" class="btn btn-primary">Guardar</button>
  </div>
</form>
