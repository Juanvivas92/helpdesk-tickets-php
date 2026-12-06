<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$foundTicket = null;
$lookupCode = strtoupper(trim($_GET['code'] ?? ''));

if ($lookupCode !== '') {
    $stmt = $pdo->prepare("SELECT * FROM tickets WHERE code = ? LIMIT 1");
    $stmt->execute([$lookupCode]);
    $foundTicket = $stmt->fetch();
    if (!$foundTicket) {
        $_SESSION['flash'] = ['msg' => "No se encontró ningún ticket con el código {$lookupCode}.", 'type' => 'warning'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['requester_name'] ?? '');
    $email    = trim($_POST['requester_email'] ?? '');
    $category = trim($_POST['category'] ?? 'Soporte General');
    $priority = in_array($_POST['priority'] ?? '', ['Baja', 'Media', 'Alta', 'Urgente'], true) ? $_POST['priority'] : 'Media';
    $subject  = trim($_POST['subject'] ?? '');
    $desc     = trim($_POST['description'] ?? '');

    if ($name === '' || $email === '' || $subject === '' || $desc === '') {
        redirect('index.php', 'Completa todos los campos obligatorios para enviar tu ticket.', 'danger');
    }

    // Generar código único TCK-XXXXX
    do {
        $code = generateTicketCode();
        $chk = $pdo->prepare("SELECT id FROM tickets WHERE code = ? LIMIT 1");
        $chk->execute([$code]);
    } while ($chk->fetch());

    $ins = $pdo->prepare("INSERT INTO tickets (code, requester_name, requester_email, category, priority, subject, description) VALUES (?,?,?,?,?,?,?)");
    $ins->execute([$code, $name, $email, $category, $priority, $subject, $desc]);

    redirect("index.php?code=" . urlencode($code), "Ticket creado con éxito. Guarda tu código de seguimiento: {$code}");
}

$pageTitle = 'Portal de Soporte y Tickets';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="card border-0 shadow-sm">
      <div class="card-body p-4">
        <h4 class="fw-bold mb-1">Abrir Nuevo Ticket de Soporte</h4>
        <p class="text-muted small mb-4">Recibirás un código de seguimiento al enviar tu solicitud.</p>

        <form method="POST">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Tu nombre *</label>
              <input type="text" name="requester_name" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Tu correo electrónico *</label>
              <input type="email" name="requester_email" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Categoría</label>
              <select name="category" class="form-select">
                <option value="Soporte General">Soporte General</option>
                <option value="Acceso / Cuenta">Acceso / Cuenta</option>
                <option value="Facturación / Pagos">Facturación / Pagos</option>
                <option value="Operaciones / Procesos">Operaciones / Procesos</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Prioridad</label>
              <select name="priority" class="form-select">
                <option value="Baja">Baja</option>
                <option value="Media" selected>Media</option>
                <option value="Alta">Alta</option>
                <option value="Urgente">Urgente</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Asunto *</label>
              <input type="text" name="subject" class="form-control" required placeholder="Ej. Problema para descargar reporte mensual">
            </div>
            <div class="col-12">
              <label class="form-label">Descripción detallada *</label>
              <textarea name="description" rows="4" class="form-control" required placeholder="Describe qué ocurrió y cuándo comenzó..."></textarea>
            </div>
          </div>
          <button type="submit" class="btn btn-primary mt-4">Enviar Ticket</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-body p-4">
        <h5 class="fw-bold mb-2">Consultar Estado de Ticket</h5>
        <p class="text-muted small mb-3">Ingresa tu código (ej. <code>TCK-10421</code>) para ver novedades.</p>
        <form method="GET" class="d-flex gap-2">
          <input type="text" name="code" value="<?= e($lookupCode) ?>" class="form-control text-uppercase" placeholder="TCK-10421" required>
          <button type="submit" class="btn btn-dark">Buscar</button>
        </form>

        <?php if ($foundTicket): ?>
          <hr>
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="fw-bold fs-6"><?= e($foundTicket['code']) ?></span>
            <span class="badge <?= statusBadge($foundTicket['status']) ?>"><?= e($foundTicket['status']) ?></span>
          </div>
          <div class="fw-semibold mb-1"><?= e($foundTicket['subject']) ?></div>
          <div class="small text-muted mb-2">
            Categoría: <?= e($foundTicket['category']) ?> · Prioridad:
            <span class="badge <?= priorityBadge($foundTicket['priority']) ?>"><?= e($foundTicket['priority']) ?></span>
          </div>
          <p class="small bg-light p-2 rounded border mb-2"><?= nl2br(e($foundTicket['description'])) ?></p>

          <div class="small fw-semibold text-secondary mb-1">Respuesta del equipo de soporte:</div>
          <?php if (!empty($foundTicket['agent_reply'])): ?>
            <div class="alert alert-info py-2 px-3 small mb-0"><?= nl2br(e($foundTicket['agent_reply'])) ?></div>
          <?php else: ?>
            <div class="text-muted small fst-italic">Aún sin respuesta registrada. Estamos trabajando en ello.</div>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>