<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$meal_id = $_GET['id'] ?? 0;

if ($meal_id > 0) {
    // Verify that the meal belongs to the current user
    $stmt = $pdo->prepare("DELETE FROM meals WHERE id = ? AND user_id = ?");
    $stmt->execute([$meal_id, $_SESSION['user_id']]);
}

header('Location: index.php');
exit();
