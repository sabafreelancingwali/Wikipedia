<?php
// edit_article.php - Edit Article
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}
include 'db.php';

$articleId = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->execute([$articleId]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {
    die("Article not found");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $content = $_POST['content'];
    $reason = $_POST['reason'];
    $userId = $_SESSION['user_id'];

    try {
        $stmt = $pdo->prepare("UPDATE articles SET content = ?, status = 'draft' WHERE id = ?");
        $stmt->execute([$content, $articleId]);

        $stmt = $pdo->prepare("INSERT INTO revisions (article_id, content, edited_by, reason) VALUES (?, ?, ?, ?)");
        $stmt->execute([$articleId, $content, $userId, $reason]);

        echo "<script>redirectTo('view_article.php?id=$articleId');</script>";
    } catch (PDOException $e) {
        echo "<p style='color: red; text-align: center;'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Article</title>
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
        textarea, input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }
        textarea { height: 400px; resize: vertical; }
        input:focus, textarea:focus { border-color: #3b4cca; outline: none; }
        button {
            background: #1a2a44;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 1.1em;
            transition: background 0.3s;
        }
        button:hover { background: #3b4cca; }
        a {
            display: block;
            text-align: center;
            color: #3b4cca;
            text-decoration: none;
            margin-top: 15px;
            font-weight: bold;
        }
        a:hover { text-decoration: underline; }
        @media (max-width: 768px) {
            .container { padding: 10px; }
            textarea { height: 300px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Article: <?php echo htmlspecialchars($article['title']); ?></h2>
        <form method="POST">
            <textarea name="content" required><?php echo htmlspecialchars($article['content']); ?></textarea>
            <input type="text" name="reason" placeholder="Reason for edit" required>
            <button type="submit">Update Article</button>
        </form>
        <a href="#" onclick="redirectTo('view_article.php?id=<?php echo $articleId; ?>')">Cancel</a>
    </div>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>