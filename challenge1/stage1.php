<?php
session_start();

if (!isset($_SESSION['current_flag'])) {
    $_SESSION['current_flag'] = "WebCTF{" . bin2hex(random_bytes(8)) . "}";
}

$message = "";
$status_class = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitted_flag = trim($_POST['flag'] ?? '');

    if ($submitted_flag === $_SESSION['current_flag']) {
        $message = "Congratulations! You found the correct flag.";
        $status_class = "success";

        $_SESSION['current_flag'] = "WebCTF{" . bin2hex(random_bytes(8)) . "}";

        header("Refresh: 4; url=http://0.0.0.0:8000/index.php");
    } else {
        $message = "Incorrect flag. Please try again.";
        $status_class = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/stage1.css">
    <link rel="shortcut icon" href="/assets/image/terminal.png" type="image/x-icon">
    <title>Password Cracking | Challenge</title>
</head>
<body>

    <div class="container">
        <h1>PASSWORD CRACKING</h1>
        <p>Complete the challenge first, then submit</p>
        <p class="secondp">the flag you discovered.</p>
        <div class="starting">
            <button onclick="start1()">START CHALLENGE ↗</button>
        </div>
        <hr>
        <div class="flag">
            <h3>FLAG</h3>
            <?php if (!empty($message)): ?>
                <div class="feedback-message <?php echo $status_class; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            <form action="stage1.php" method="post">
                <input type="text" name="flag" placeholder="WebCTF{enter_your_flag_here}" required>
                <div class="submitFlag">
                    <button type="submit">SUBMIT FLAG</button>
                    <br>
                    <div class="backer">
                        <a href="/challenges.php">Back?</a>                
                    </div>                    
                </div>
            </form>
        </div>
    </div>
    
    <script src="/assets/js/nextPage.js"></script>
</body>
</html>