<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gestión de Turnos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
      <a class="navbar-brand" href="#">Turnos</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto">
          <?php if (Auth::check()): ?>
            <?php if (Auth::user()['rol'] === 'admin'): ?>
              <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>admin">Dashboard</a></li>
              <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>usuarios">Usuarios</a></li>
            <?php endif; ?>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>turnos">Turnos</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>historial">Historial</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>logout">Salir</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container">
    <?php if (Auth::check()): ?>
      <div class="alert alert-info">
        Hola, <strong><?= htmlspecialchars(Auth::user()['nombre']) ?></strong> (<?= Auth::user()['rol'] ?>)
      </div>
    <?php endif; ?>

    <?php require VIEW_PATH . '/' . $currentView . '.php'; ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
