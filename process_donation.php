<?php
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register_donation'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $amount = $_POST['amount'];
    $frequency = $_POST['frequency'];
    $message = $_POST['message'] ?? '';

    try {
        $stmt = $pdo->prepare("INSERT INTO donation_registrations (name, email, phone, amount, frequency, message) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $amount, $frequency, $message]);

        header('Location: donate.php?success=1');
        exit();
    } catch(PDOException $e) {
        header('Location: donate.php?error=1');
        exit();
    }
}
?>