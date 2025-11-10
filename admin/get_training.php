<?php
require_once '../includes/config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM trainings WHERE id = ?");
    $stmt->execute([$id]);
    $training = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($training) {
        echo json_encode($training);
    } else {
        echo json_encode(['error' => 'Training not found']);
    }
}
?>