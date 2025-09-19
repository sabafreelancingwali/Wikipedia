<?php
// revert.php - Revert to Previous Revision
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}
include 'db.php';

$articleId = $_GET['id'];
$revId = $_GET['rev'];

$stmt = $pdo->prepare("SELECT content FROM revisions WHERE id = ? AND article_id = ?");
$stmt->execute([$revId, $articleId]);
$rev = $stmt->fetch(PDO::FETCH_ASSOC);

if ($rev) {
    try {
        $stmt = $pdo->prepare("UPDATE articles SET content = ?, status = 'draft' WHERE id = ?");
        $stmt->execute([$rev['content'], $articleId]);

        $stmt = $pdo->prepare("INSERT INTO revisions (article_id, content, edited_by, reason) VALUES (?, ?, ?, 'Reverted to previous version')");
        $stmt->execute([$articleId, $rev['content'], $_SESSION['user_id']]);

        echo "<script>redirectTo('view_article.php?id=$articleId');</script>";
    } catch (PDOException $e) {
        echo "<p style='color: red; text-align: center;'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
} else {
    die("Revision not found");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reverting...</title>
</head>
<body>
</body>
</html>