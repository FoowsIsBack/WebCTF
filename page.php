<?php

session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.html");
    exit;
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/page.css">
    <link rel="shortcut icon" href="/assets/image/1.png" type="image/x-icon">
    <title>Welcome</title>
</head>
<body>

<div class="container">
    <h1>WELCOME TO MY PAGE!!!</h1>
    <div class="clicker">
        <a href="logout.php">
            <button>Logout</button>
        </a>
    </div>

</div>

</body>
</html>