<?php
require_once '../includes/config.php';

if (!isLoggedIn()) {
    header('Location: index.php');
    exit();
}

// Get current admin user info
$stmt = $pdo->prepare("SELECT * FROM admin_users WHERE id = ?");
$stmt->execute([$_SESSION['admin_id']]);
$currentAdmin = $stmt->fetch();
?>