<?php
require_once __DIR__ . '/../backend/config.php';

// Vérifier si admin connecté
if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . APP_URL . '/admin/login.php');
    exit;
}

header('Location: ' . APP_URL . '/admin/dashboard.php');
exit;