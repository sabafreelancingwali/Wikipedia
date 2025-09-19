<?php
// create_article.php - Create New Article
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}
include 'db.php';

$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $categoryId = $_POST['category'];
    $userId = $_SESSION['user_id'];

    // Basic validation
    if (empty($title) || empty($content) || empty($categoryId)) {
        $errorMessage = "All fields are required.";
    } else {
        try {
            // Check if title already exists
            $stmt = $pdo->prepare("SELECT id FROM articles WHERE title = ?");
            $stmt->execute([$title]);
            if ($stmt->fetch()) {
                $errorMessage = "An article with this title already exists.";
            } else {
                // Insert article
                $stmt = $pdo->prepare("INSERT INTO articles (title, content, created_by, status) VALUES (?, ?, ?, 'draft')");
                $stmt->execute([$title, $content, $userId]);
                $articleId = $pdo->lastInsertId();

                // Associate with category
                $stmt = $pdo->prepare("INSERT INTO article_categories (article_id, category_id) VALUES (?, ?)");
                $stmt->execute([$articleId, $categoryId]);

                // Record initial revision
                $stmt = $pdo->prepare("INSERT INTO revisions (article_id, content, edited_by, reason) VALUES (?, ?, ?, 'Initial creation')");
                $stmt->execute([$articleId, $content, $userId]);

                $successMessage = "Article created successfully! It is pending approval.";
                // Redirect after a brief delay to show success message
                echo "<script>setTimeout(() => redirectTo('view_article.php?id=$articleId'), 2000);</script>";
            }
        } catch (PDOException $e) {
            $errorMessage = "Error: " . htmlspecialchars($e->getMessage());
        }
    }
}

$stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Article</title>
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
        .message { text-align: center; padding: 10px; margin-bottom: 20px; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
        textarea, input, select {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }
        textarea { height: 400px; resize: vertical; }
        input:focus, textarea:focus, select:focus { border-color: #3b4cca; outline: none; }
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
        <h2>Create New Article</h2>
        <?php if ($successMessage): ?>
            <div class="message success"><?php echo htmlspecialchars($successMessage); ?></div>
        <?php elseif ($errorMessage): ?>
            <div class="message error"><?php echo htmlspecialchars($errorMessage); ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="title" placeholder="Article Title" required>
            <select name="category" required>
                <option value="">Select Category</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                <?php endforeach; ?>
            </select>
            <textarea name="content" placeholder="Write your article here..." required></textarea>
            <button type="submit">Create Article</button>
        </form>
        <a href="#" onclick="redirectTo('index.php')">Back to Home</a>
    </div>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>