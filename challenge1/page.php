<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.html");
    exit;
}

if (!isset($_SESSION['current_flag'])) {
    $_SESSION['current_flag'] = "WebCTF{" . bin2hex(random_bytes(8)) . "}";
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
    <h1>CONGRATULATIONS</h1>
    <p>FLAG -> <span class="flagresult"><?php echo htmlspecialchars($_SESSION['current_flag']); ?></span></p>
    <div class="clicker">
        <a href="logout.php">
            <button>Logout</button>
        </a>
    </div>
</div>

</body>
</html>