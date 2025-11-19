<?php
require 'db.php';

$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';

if (!empty($title)) {
    $stmt = $pdo->prepare("INSERT INTO todos (title, description) VALUES (?, ?)");
    $stmt->execute([$title, $description]);
}

header("Location: index.php");
exit;
