<?php
require_once '../includes/config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM testimonials WHERE id = ?");
    $stmt->execute([$id]);
    $testimonial = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($testimonial) {
        echo json_encode($testimonial);
    } else {
        echo json_encode(['error' => 'Testimonial not found']);
    }
}
?>