<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireAgentLogin(string $basePath = ''): void {
    if (empty($_SESSION['agent_id'])) {
        header("Location: {$basePath}login.php");
        exit;
    }
}