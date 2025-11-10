<?php
session_start();
require_once '../includes/config.php';

if(!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['title'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $author_id = $_SESSION['admin_id'];

    // Handle image upload
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/blogs/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $image = time() . '_' . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $image);
    }

    $stmt = $pdo->prepare("INSERT INTO blogs (title, content, image, author_id) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $content, $image, $author_id]);

    header('Location: blogs.php');
    exit();
}
?>