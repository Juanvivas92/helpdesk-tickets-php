<?php
function e(?string $str): string {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $url, string $msg = '', string $type = 'success'): void {
    if ($msg !== '') {
        $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
    }
    header("Location: $url");
    exit;
}

function renderFlash(): void {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        echo '<div class="alert alert-' . e($f['type']) . ' alert-dismissible fade show" role="alert">'
           . e($f['msg'])
           . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        unset($_SESSION['flash']);
    }
}

function generateTicketCode(): string {
    return 'TCK-' . random_int(10000, 99999);
}

function statusBadge(string $status): string {
    return match ($status) {
        'Abierto' => 'bg-danger',
        'En proceso' => 'bg-warning text-dark',
        'Resuelto' => 'bg-success',
        'Cerrado' => 'bg-secondary',
        default => 'bg-dark',
    };
}

function priorityBadge(string $priority): string {
    return match ($priority) {
        'Urgente' => 'bg-danger',
        'Alta' => 'bg-warning text-dark',
        'Media' => 'bg-info text-dark',
        'Baja' => 'bg-light text-dark border',
        default => 'bg-secondary',
    };
}