<?php
declare(strict_types=1);

function ensure_session(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function is_admin(): bool {
    ensure_session();
    return isset($_SESSION['user']['rol']) && $_SESSION['user']['rol'] === 'admin';
}

function require_admin(): void {
    ensure_session();
    if (!isset($_SESSION['user'])) {
        header("Location: /Control/login.php");
        exit;
    }
    if (!is_admin()) {
        http_response_code(403);
        echo "Acceso denegado";
        exit;
    }
}
