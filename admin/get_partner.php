<?php
require_once '../includes/config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM partners WHERE id = ?");
    $stmt->execute([$id]);
    $partner = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($partner) {
        echo json_encode($partner);
    } else {
        echo json_encode(['error' => 'Partner not found']);
    }
}
?>