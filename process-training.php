<?php
require_once 'includes/config.php';

if($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['apply_training'])) {
    header('Location: training.php');
    exit();
}

// Ensure table exists
$createSql = "CREATE TABLE IF NOT EXISTS training_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200),
    email VARCHAR(150),
    phone VARCHAR(50),
    location VARCHAR(255),
    education VARCHAR(255),
    skills TEXT,
    motivation TEXT,
    resume VARCHAR(255),
    status ENUM('New','Reviewed','Accepted','Rejected') DEFAULT 'New',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$pdo->exec($createSql);

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone'] ?? '');
$location = trim($_POST['location'] ?? '');
$education = trim($_POST['education'] ?? '');
$skills = trim($_POST['skills'] ?? '');
$motivation = trim($_POST['motivation'] ?? '');
$resumePath = null;

// handle resume upload
if(isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = __DIR__ . '/uploads/training/';
    if(!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
    $original = basename($_FILES['resume']['name']);
    $ext = pathinfo($original, PATHINFO_EXTENSION);
    $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $original);
    $target = $uploadDir . $filename;
    if(move_uploaded_file($_FILES['resume']['tmp_name'], $target)) {
        $resumePath = 'uploads/training/' . $filename;
    }
}

// insert
$stmt = $pdo->prepare("INSERT INTO training_applications (name,email,phone,location,education,skills,motivation,resume) VALUES (?,?,?,?,?,?,?,?)");
$stmt->execute([$name,$email,$phone,$location,$education,$skills,$motivation,$resumePath]);

// send notification email to admin (best-effort)
$to = 'info@apadinafrica.org';
$subject = 'New Training Application: ' . $name;
$message = "A new training application was submitted:\n\nName: $name\nEmail: $email\nPhone: $phone\nLocation: $location\nEducation: $education\n\nMotivation:\n$motivation\n\nSkills:\n$skills\n";
if($resumePath) {
    $message .= "\nResume: " . $_SERVER['HTTP_HOST'] . '/' . $resumePath . "\n";
}
$headers = 'From: noreply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . "\r\n" . 'Reply-To: ' . $email . "\r\n";
@mail($to, $subject, $message, $headers);

// redirect back with success
header('Location: training.php?success=1');
exit();
