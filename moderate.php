<?php
// moderate.php - Approve/Reject Article (Admin Only)
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}
include 'db.php';

$articleId = $_GET['id'];
$action = $_GET['action'];

if ($action == 'approve') {
    $status = 'approved';
} elseif ($action == 'reject') {
    $status = 'rejected';
} else {
    die("Invalid action");
}

try {
    $stmt = $pdo->prepare("UPDATE articles SET status = ? WHERE id = ?");
    $stmt->execute([$status, $articleId]);
    echo "<script>redirectTo('view_article.php?id=$articleId');</script>";
} catch (PDOException $e) {
    echo "<p style='color: red; text-align: center;'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moderating...</title>
</head>
<body>
</body>
</html>