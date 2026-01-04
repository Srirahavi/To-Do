<?php
require_once 'includes/config.php';
require_once 'includes/Task.php';

$taskManager = new Task();

// Get task ID from URL
$id = $_GET['id'] ?? 0;

if ($id) {
    $taskManager->delete($id);
}

// Redirect back to main page
header('Location: index.php');
exit();