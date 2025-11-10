<?php
require_once '../includes/config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM donation_registrations WHERE id = ?");
    $stmt->execute([$id]);
    $donation = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($donation) {
        echo json_encode($donation);
    } else {
        echo json_encode(['error' => 'Donation registration not found']);
    }
}
?>