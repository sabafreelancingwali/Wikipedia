<?php
// logout.php - User Logout
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging Out</title>
    <script>
        function redirectTo(url) {
            window.location.href = url;
        }
        redirectTo('index.php');
    </script>
</head>
<body>
</body>
</html>