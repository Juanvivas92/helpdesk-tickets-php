<?php
require_once __DIR__ . '/includes/auth.php';
requireAgentLogin();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$statusFilter = $_GET['status'] ?? '';
$priorityFilter = $_GET['priority'] ?? '';
$search = trim($_GET['q'] ?? '');

$allowedStatuses = ['Abierto', 'En proceso', 'Resuelto', 'Cerrado'];
$allowedPriorities = ['Baja', 'Media', 'Alta', 'Urgente'];

$where = [];
$params = [];

if (in_array($statusFilter, $allowedStatuses, true)) {
    $where[] = "status = ?";
    $params[] = $statusFilter;
}
if (in_array($priorityFilter, $allowedPriorities, true)) {
    $where[] = "priority = ?";
    $params[] = $priorityFilter;
}
if ($search !== '') {
    $where[] = "(code LIKE ? OR requester_name LIKE ? OR subject LIKE ?)";
    $like = "%{$search}%";
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

$sql = "SELECT * FROM tickets";
if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY FIELD(priority, 'Urgente', 'Alta', 'Media', 'Baja'), id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tickets = $stmt->fetchAll();

$openCount = (int)$pdo->query("SELECT COUNT(*) FROM tickets WHERE status = 'Abierto'")->fetchColumn();
$inProgressCount = (int)$pdo->query("SELECT COUNT(*) FROM tickets WHERE status = 'En proceso'")->fetchColumn();
$resolvedCount = (int)$pdo->query("SELECT COUNT(*) FROM tickets WHERE status IN ('Resuelto', 'Cerrado')")->fetchColumn();

$pageTitle = 'Panel de Agente';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="text-muted small">Tickets Abiertos</div>
        <div class="fs-3 fw-bold text-danger"><?= $openCount ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="text-muted small">En Proceso</div>
        <div class="fs-3 fw-bold text-warning"><?= $inProgressCount ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="text-muted small">Resueltos / Cerrados</div>
        <div class="fs-3 fw-bold text-success"><?= $resolvedCount ?></div>
      </div>
    </div>
  </div>
</div>

<div class="card border-0 shadow-sm mb-4">
  <div class="card-body">
    <form method="GET" class="row g-2 align-items-center">
      <div class="col-md-4">
        <input type="text" name="q" value="<?= e($search) ?>" class="form-control" placeholder="Buscar por código, solicitante o asunto...">
      </div>
      <div class="col-md-3">
        <select name="status" class="form-select">
          <option value="">Todos los estados</option>
          <?php foreach ($allowedStatuses as $st): ?>
            <option value="<?= $st ?>" <?= $statusFilter === $st ? 'selected' : '' ?>><?= $st ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <select name="priority" class="form-select">
          <option value="">Todas las prioridades</option>
          <?php foreach ($allowedPriorities as $pr): ?>
            <option value="<?= $pr ?>" <?= $priorityFilter === $pr ? 'selected' : '' ?>><?= $pr ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2 d-flex gap-1">
        <button type="submit" class="btn btn-dark w-100">Filtrar</button>
        <a href="agent_panel.php" class="btn btn-outline-secondary">X</a>
      </div>
    </form>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Código</th>
          <th>Asunto y Solicitante</th>
          <th>Prioridad</th>
          <th>Estado</th>
          <th class="text-end">Gestión</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$tickets): ?>
          <tr><td colspan="5" class="text-center py-4 text-muted">No hay tickets con ese criterio.</td></tr>
        <?php endif; ?>
        <?php foreach ($tickets as $t): ?>
          <tr>
            <td class="fw-bold"><?= e($t['code']) ?></td>
            <td>
              <div class="fw-semibold"><?= e($t['subject']) ?></div>
              <div class="small text-muted"><?= e($t['requester_name']) ?> · <?= e($t['category']) ?></div>
            </td>
            <td><span class="badge <?= priorityBadge($t['priority']) ?>"><?= e($t['priority']) ?></span></td>
            <td><span class="badge <?= statusBadge($t['status']) ?>"><?= e($t['status']) ?></span></td>
            <td class="text-end">
              <a href="ticket_manage.php?id=<?= (int)$t['id'] ?>" class="btn btn-sm btn-primary">Atender</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>