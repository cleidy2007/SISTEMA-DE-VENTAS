<?php
// Inicializa la sesión y guarda el usuario_id en $_SESSION
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../src/session_helper.php';
if (isset($_SESSION['usuario'])) {
    $_SESSION['usuario_id'] = getUsuarioId($conn, $_SESSION['usuario']);
}
?>
