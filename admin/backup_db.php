<?php
require_once '../includes/config.php';
redirectIfNotLoggedIn();

$backupFile = '../backups/apad_db_' . date('Y-m-d_H-i-s') . '.sql';
$command = "mysqldump -u root apad_db > " . $backupFile;

if (!file_exists('../backups')) {
    mkdir('../backups', 0777, true);
}

exec($command, $output, $return_var);

if ($return_var === 0) {
    setFlashMessage('success', 'Database backup created successfully.');
} else {
    setFlashMessage('danger', 'Failed to create database backup.');
}

header('Location: settings.php');
exit();