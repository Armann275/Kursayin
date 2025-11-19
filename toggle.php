<?php
require 'db.php';

$id = $_POST['id'] ?? 0;

$stmt = $pdo->prepare("UPDATE todos SET done = NOT done WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
