<?php
// view_article.php - View Article
include 'db.php';
session_start();

$articleId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$userId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

// Fetch article, allowing creator or admin to view drafts
$query = "SELECT a.*, u.username FROM articles a JOIN users u ON a.created_by = u.id WHERE a.id = ?";
$params = [$articleId];

if (!$isAdmin && $userId !== 0) {
    // Non-admins can only see their own drafts or approved articles
    $query .= " AND (a.status = 'approved' OR a.created_by = ?)";
    $params[] = $userId;
} elseif (!$isAdmin && $userId === 0) {
    // Guests can only see approved articles
    $query .= " AND a.status = 'approved'";
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

$errorMessage = '';
if (!$article) {
    $errorMessage = "Article not found.";
    // Check if article exists but is not approved
    $stmt = $pdo->prepare("SELECT status FROM articles WHERE id = ?");
    $stmt->execute([$articleId]);
    $articleCheck = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($articleCheck && $articleCheck['status'] !== 'approved') {
        $errorMessage = "Article is not yet approved.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $article ? htmlspecialchars($article['title']) : 'Article Not Found'; ?></title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
            color: #333;
            margin: 0;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }
        h1 { color: #1a2a44; }
        .meta { color: #555; font-size: 0.9em; margin-bottom: 20px; }
        .content { line-height: 1.8; font-size: 1.1em; }
        .actions { margin-top: 20px; }
        .actions a {
            background: #1a2a44;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-right: 10px;
            font-weight: bold;
            transition: background 0.3s;
        }
        .actions a:hover { background: #3b4cca; }
        .error { text-align: center; color: #721c24; background: #f8d7da; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
        @media (max-width: 768px) {
            .container { padding: 10px; }
            .actions a { display: inline-block; margin: 5px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if ($errorMessage): ?>
            <div class="error"><?php echo htmlspecialchars($errorMessage); ?></div>
            <a href="#" onclick="redirectTo('index.php')">Back to Home</a>
        <?php else: ?>
            <h1><?php echo htmlspecialchars($article['title']); ?></h1>
            <div class="meta">
                <p>By: <?php echo htmlspecialchars($article['username']); ?> | Last Updated: <?php echo $article['updated_at']; ?> | Status: <?php echo ucfirst($article['status']); ?></p>
            </div>
            <div class="content">
                <?php echo nl2br(htmlspecialchars($article['content'])); ?>
            </div>
            <div class="actions">
                <?php if (isset($_SESSION['user_id']) && ($article['created_by'] == $userId || $isAdmin)): ?>
                    <a href="#" onclick="redirectTo('edit_article.php?id=<?php echo $articleId; ?>')">Edit</a>
                    <a href="#" onclick="redirectTo('history.php?id=<?php echo $articleId; ?>')">View History</a>
                <?php endif; ?>
                <?php if ($isAdmin): ?>
                    <?php if ($article['status'] !== 'approved'): ?>
                        <a href="#" onclick="redirectTo('moderate.php?id=<?php echo $articleId; ?>&action=approve')">Approve</a>
                    <?php endif; ?>
                    <?php if ($article['status'] !== 'rejected'): ?>
                        <a href="#" onclick="redirectTo('moderate.php?id=<?php echo $articleId; ?>&action=reject')">Reject</a>
                    <?php endif; ?>
                <?php endif; ?>
                <a href="#" onclick="redirectTo('index.php')">Back to Home</a>
            </div>
        <?php endif; ?>
    </div>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>