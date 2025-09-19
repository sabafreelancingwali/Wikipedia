<?php
// category.php - Category View
include 'db.php';

$catId = $_GET['id'];
$stmt = $pdo->prepare("SELECT name FROM categories WHERE id = ?");
$stmt->execute([$catId]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {
    die("Category not found");
}

$stmt = $pdo->prepare("SELECT a.* FROM articles a JOIN article_categories ac ON a.id = ac.article_id WHERE ac.category_id = ? AND a.status = 'approved'");
$stmt->execute([$catId]);
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category: <?php echo htmlspecialchars($category['name']); ?></title>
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
        }
        h2 { color: #1a2a44; text-align: center; }
        .article-card {
            background: white;
            padding: 20px;
            margin: 10px 0;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .article-card:hover { transform: translateY(-5px); }
        .article-card h3 { margin: 0 0 10px; color: #1a2a44; }
        .article-card a { color: #3b4cca; text-decoration: none; font-weight: bold; }
        .article-card a:hover { text-decoration: underline; }
        a.back { display: block; text-align: center; color: #3b4cca; text-decoration: none; font-weight: bold; margin-top: 20px; }
        a.back:hover { text-decoration: underline; }
        @media (max-width: 768px) {
            .container { padding: 10px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Category: <?php echo htmlspecialchars($category['name']); ?></h2>
        <?php if (count($articles) > 0): ?>
            <?php foreach ($articles as $article): ?>
                <div class="article-card">
                    <h3><?php echo htmlspecialchars($article['title']); ?></h3>
                    <p><?php echo substr(htmlspecialchars($article['content']), 0, 200) . '...'; ?></p>
                    <a href="#" onclick="redirectTo('view_article.php?id=<?php echo $article['id']; ?>')">Read More</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align: center;">No articles found in this category.</p>
        <?php endif; ?>
        <a href="#" class="back" onclick="redirectTo('index.php')">Back to Home</a>
    </div>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>