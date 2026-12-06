<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$pageTitle = $pageTitle ?? 'Helpdesk Remoto';
$base = $base ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | Helpdesk Ops</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= $base ?>index.php">Helpdesk Remoto</a>
    <div class="d-flex align-items-center gap-2">
      <a href="<?= $base ?>index.php" class="btn btn-sm btn-outline-light">Portal Cliente</a>
      <?php if (!empty($_SESSION['agent_id'])): ?>
        <a href="<?= $base ?>agent_panel.php" class="btn btn-sm btn-info">Panel Agente</a>
        <span class="text-light small d-none d-md-inline ms-1"><?= e($_SESSION['agent_name'] ?? '') ?></span>
        <a href="<?= $base ?>logout.php" class="btn btn-sm btn-outline-warning">Salir</a>
      <?php else: ?>
        <a href="<?= $base ?>login.php" class="btn btn-sm btn-primary">Acceso Agente</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<main class="container pb-5">
<?php renderFlash(); ?>