<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Main Page - MVC PHP</title>
</head>
<body>
    <h1> Welcome </h1>
    <h2> This is the Main Page </h2>
    <p> This file path is app/Views </p>

    <?php
    if (isset($name)) {
        echo "<p>Xin chao, **" . htmlspecialchars($name) , "**!</p>";
    }
    ?>
    
</body>
</html>