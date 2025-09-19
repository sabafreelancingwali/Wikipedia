<?php
// search.php - Search Articles
include 'db.php';

$query = isset($_GET['q']) ? $_GET['q'] : '';

if ($query) {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE (title LIKE ? OR content LIKE ?) AND status = 'approved'");
    $stmt->execute(['%' . $query . '%', '%' . $query . '%']);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $results = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Articles</title>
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
        form {
            display: flex;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        input {
            flex: 1;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px 0 0 5px;
            transition: border-color 0.3s;
        }
        input:focus { border-color: #3b4cca; outline: none; }
        button {
            background: #1a2a44;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 0 5px 5px 0;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover { background: #3b4cca; }
        .result {
            background: white;
            padding: 20px;
            margin: 10px 0;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .result:hover { transform: translateY(-5px); }
        .result h3 { margin: 0 0 10px; color: #1a2a44; }
        .result a { color: #3b4cca; text-decoration: none; font-weight: bold; }
        .result a:hover { text-decoration: underline; }
        a.back { display: block; text-align: center; color: #3b4cca; text-decoration: none; font-weight: bold; margin-top: 20px; }
        a.back:hover { text-decoration: underline; }
        @media (max-width: 768px) {
            .container { padding: 10px; }
            form { flex-direction: column; }
            input, button { border-radius: 5px; margin: 5px 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Search Articles</h2>
        <form method="GET">
            <input type="text" name="q" placeholder="Search by title or keyword" value="<?php echo htmlspecialchars($query); ?>" required>
            <button type="submit">Search</button>
        </form>
        <?php if ($query): ?>
            <?php if (count($results) > 0): ?>
                <?php foreach ($results as $result): ?>
                    <div class="result">
                        <h3><?php echo htmlspecialchars($result['title']); ?></h3>
                        <p><?php echo substr(htmlspecialchars($result['content']), 0, 200) . '...'; ?></p>
                        <a href="#" onclick="redirectTo('view_article.php?id=<?php echo $result['id']; ?>')">Read More</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center;">No results found for "<?php echo htmlspecialchars($query); ?>"</p>
            <?php endif; ?>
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