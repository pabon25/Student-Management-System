<?php
require_once '../includes/config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM partnership_requests WHERE id = ?");
    $stmt->execute([$id]);
    $partnership = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($partnership) {
        echo json_encode($partnership);
    } else {
        echo json_encode(['error' => 'Partnership request not found']);
    }
}
?>