<?php
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $subject, $message]);
        
        // Redirect back with success message
        header('Location: index.php?contact=success#contact');
        exit();
    } catch (PDOException $e) {
        // Redirect back with error message
        header('Location: index.php?contact=error#contact');
        exit();
    }
} else {
    // If not POST request, redirect to homepage
    header('Location: index.php');
    exit();
}