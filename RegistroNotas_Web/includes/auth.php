<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['profesor_id'])) {
    header("Location: /login/login_profesor.php");
    exit;
}
?>
