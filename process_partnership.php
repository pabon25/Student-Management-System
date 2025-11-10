<?php
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_partnership'])) {
    $organization_name = $_POST['organization_name'];
    $email = $_POST['email'];
    $contact_person = $_POST['contact_person'];
    $message = $_POST['message'];

    try {
        $stmt = $pdo->prepare("INSERT INTO partnership_requests (organization_name, email, contact_person, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$organization_name, $email, $contact_person, $message]);

        // Redirect back with success message
        header('Location: partners.php?success=1');
        exit();
    } catch (PDOException $e) {
        // Handle error
        header('Location: partners.php?error=1');
        exit();
    }
}
?>