<?php
// index.php - Homepage
session_start();
include 'db.php';

// Fetch featured and recent articles
$stmt = $pdo->prepare("SELECT * FROM articles WHERE status = 'approved' ORDER BY updated_at DESC LIMIT 5");
$stmt->execute();
$recentArticles = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT * FROM articles WHERE status = 'approved' ORDER BY RAND() LIMIT 3");
$stmt->execute();
$featuredArticles = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query("SELECT * FROM categories LIMIT 10");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wikipedia Clone</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
            color: #333;
        }
        header {
            background: #1a2a44;
            color: white;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
        }
        header h1 { margin: 0; font-size: 2.5em; }
        nav {
            background: #3b4cca;
            padding: 15px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        nav a {
            color: white;
            margin: 0 20px;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s;
        }
        nav a:hover { color: #ffd700; }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }
        .section { margin-bottom: 40px; }
        .article-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin: 10px 0;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .article-card:hover { transform: translateY(-5px); }
        .article-card h3 { margin: 0 0 10px; color: #1a2a44; }
        .article-card p { margin: 0 0 10px; color: #555; }
        .article-card a { color: #3b4cca; text-decoration: none; font-weight: bold; }
        .article-card a:hover { text-decoration: underline; }
        .category-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .category {
            background: #e0e0e0;
            padding: 10px 20px;
            border-radius: 20px;
            transition: background 0.3s;
        }
        .category:hover { background: #3b4cca; }
        .category a { color: #333; text-decoration: none; }
        .category:hover a { color: white; }
        footer {
            background: #1a2a44;
            color: white;
            text-align: center;
            padding: 15px;
            position: relative;
            bottom: 0;
            width: 100%;
        }
        @media (max-width: 768px) {
            header h1 { font-size: 1.8em; }
            nav a { display: block; margin: 10px 0; }
            .container { padding: 10px; }
            .article-card { padding: 15px; }
        }
    </style>
</head>
<body>
    <header>
        <h1>Wikipedia Clone</h1>
        <p>The Free Knowledge Hub</p>
    </header>
    <nav>
        <a href="#" onclick="redirectTo('index.php')">Home</a>
        <a href="#" onclick="redirectTo('search.php')">Search</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="#" onclick="redirectTo('create_article.php')">Create Article</a>
            <a href="#" onclick="redirectTo('profile.php')">Profile</a>
            <a href="#" onclick="redirectTo('logout.php')">Logout</a>
        <?php else: ?>
            <a href="#" onclick="redirectTo('login.php')">Login</a>
            <a href="#" onclick="redirectTo('signup.php')">Signup</a>
        <?php endif; ?>
    </nav>
    <div class="container">
        <div class="section">
            <h2>Featured Articles</h2>
            <?php foreach ($featuredArticles as $article): ?>
                <div class="article-card">
                    <h3><?php echo htmlspecialchars($article['title']); ?></h3>
                    <p><?php echo substr(htmlspecialchars($article['content']), 0, 200) . '...'; ?></p>
                    <a href="#" onclick="redirectTo('view_article.php?id=<?php echo $article['id']; ?>')">Read More</a>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="section">
            <h2>Recently Updated</h2>
            <?php foreach ($recentArticles as $article): ?>
                <div class="article-card">
                    <h3><?php echo htmlspecialchars($article['title']); ?></h3>
                    <p><?php echo substr(htmlspecialchars($article['content']), 0, 200) . '...'; ?></p>
                    <a href="#" onclick="redirectTo('view_article.php?id=<?php echo $article['id']; ?>')">Read More</a>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="section">
            <h2>Categories</h2>
            <div class="category-list">
                <?php foreach ($categories as $cat): ?>
                    <div class="category">
                        <a href="#" onclick="redirectTo('category.php?id=<?php echo $cat['id']; ?>')"><?php echo htmlspecialchars($cat['name']); ?></a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <footer>
        <p>&copy; 2025 Wikipedia Clone. All rights reserved.</p>
    </footer>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>