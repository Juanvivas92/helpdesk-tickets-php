<?php
require_once __DIR__ . '/includes/auth.php';
requireAgentLogin();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM tickets WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$ticket = $stmt->fetch();

if (!$ticket) {
    redirect('agent_panel.php', 'Ticket no encontrado.', 'warning');
}

$allowedStatuses = ['Abierto', 'En proceso', 'Resuelto', 'Cerrado'];
$allowedPriorities = ['Baja', 'Media', 'Alta', 'Urgente'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status   = in_array($_POST['status'] ?? '', $allowedStatuses, true) ? $_POST['status'] : $ticket['status'];
    $priority = in_array($_POST['priority'] ?? '', $allowedPriorities, true) ? $_POST['priority'] : $ticket['priority'];
    $reply    = trim($_POST['agent_reply'] ?? '');

    $upd = $pdo->prepare("UPDATE tickets SET status = ?, priority = ?, agent_reply = ? WHERE id = ?");
    $upd->execute([$status, $priority, $reply !== '' ? $reply : null, $id]);

    redirect("ticket_manage.php?id={$id}", 'Ticket actualizado correctamente.');
}

$canned = $pdo->query("SELECT * FROM canned_responses ORDER BY id ASC")->fetchAll();

$pageTitle = 'Gestionar ' . $ticket['code'];
require_once __DIR__ . '/includes/header.php';
?>

<div class="row g-4">
  <div class="col-lg-6">
    <div class="card border-0 shadow-sm">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h5 class="fw-bold mb-0"><?= e($ticket['code']) ?></h5>
          <span class="badge <?= statusBadge($ticket['status']) ?>"><?= e($ticket['status']) ?></span>
        </div>
        <div class="fw-semibold fs-6 mb-2"><?= e($ticket['subject']) ?></div>
        <div class="small text-muted mb-3">
          Solicitante: <strong><?= e($ticket['requester_name']) ?></strong> (<?= e($ticket['requester_email']) ?>)<br>
          Categoría: <?= e($ticket['category']) ?> · Creado: <?= e($ticket['created_at']) ?>
        </div>
        <div class="p-3 bg-light rounded border small">
          <?= nl2br(e($ticket['description'])) ?>
        </div>
        <div class="mt-3 small text-muted">
          Enlace de consulta del cliente: <code>index.php?code=<?= e($ticket['code']) ?></code>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card border-0 shadow-sm">
      <div class="card-body p-4">
        <h5 class="fw-bold mb-3">Responder y Actualizar Estado</h5>

        <?php if ($canned): ?>
          <div class="mb-3">
            <label class="form-label small text-muted">Insertar respuesta rápida:</label>
            <div class="d-flex flex-wrap gap-1">
              <?php foreach ($canned as $c): ?>
                <button type="button" class="btn btn-sm btn-outline-secondary canned-btn" data-body="<?= e($c['body']) ?>">
                  <?= e($c['title']) ?>
                </button>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <form method="POST">
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label">Estado</label>
              <select name="status" class="form-select">
                <?php foreach ($allowedStatuses as $st): ?>
                  <option value="<?= $st ?>" <?= $ticket['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Prioridad</label>
              <select name="priority" class="form-select">
                <?php foreach ($allowedPriorities as $pr): ?>
                  <option value="<?= $pr ?>" <?= $ticket['priority'] === $pr ? 'selected' : '' ?>><?= $pr ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Respuesta para el solicitante</label>
            <textarea name="agent_reply" id="agentReplyBox" rows="5" class="form-control" placeholder="Escribe aquí la respuesta o solución..."><?= e($ticket['agent_reply']) ?></textarea>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Guardar Actualización</button>
            <a href="agent_panel.php" class="btn btn-outline-secondary">Volver al Panel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
document.querySelectorAll('.canned-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const box = document.getElementById('agentReplyBox');
    box.value = btn.getAttribute('data-body') || '';
    box.focus();
  });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>