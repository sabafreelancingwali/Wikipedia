<?php
// history.php - Revision History
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}
include 'db.php';

$articleId = $_GET['id'];
$stmt = $pdo->prepare("SELECT r.*, u.username FROM revisions r JOIN users u ON r.edited_by = u.id WHERE r.article_id = ? ORDER BY r.edited_at DESC");
$stmt->execute([$articleId]);
$revisions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revision History</title>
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
        h2 { color: #1a2a44; text-align: center; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background: #1a2a44;
            color: white;
            font-weight: bold;
        }
        td a {
            color: #3b4cca;
            text-decoration: none;
            font-weight: bold;
        }
        td a:hover { text-decoration: underline; }
        a.back {
            display: block;
            text-align: center;
            color: #3b4cca;
            text-decoration: none;
            font-weight: bold;
            margin-top: 20px;
        }
        a.back:hover { text-decoration: underline; }
        @media (max-width: 768px) {
            .container { padding: 10px; }
            table { font-size: 14px; }
            th, td { padding: 8px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Revision History</h2>
        <?php if (count($revisions) > 0): ?>
            <table>
                <tr><th>Date</th><th>Editor</th><th>Reason</th><th>Action</th></tr>
                <?php foreach ($revisions as $rev): ?>
                    <tr>
                        <td><?php echo $rev['edited_at']; ?></td>
                        <td><?php echo htmlspecialchars($rev['username']); ?></td>
                        <td><?php echo htmlspecialchars($rev['reason'] ?? 'No reason provided'); ?></td>
                        <td>
                            <?php if ($_SESSION['role'] == 'admin'): ?>
                                <a href="#" onclick="redirectTo('revert.php?id=<?php echo $articleId; ?>&rev=<?php echo $rev['id']; ?>')">Revert</a>
                            <?php else: ?>
                                <span style="color: #555;">No action</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p style="text-align: center;">No revisions found.</p>
        <?php endif; ?>
        <a href="#" class="back" onclick="redirectTo('view_article.php?id=<?php echo $articleId; ?>')">Back to Article</a>
    </div>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>