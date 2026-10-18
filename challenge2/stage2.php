<?php
$message = '';
$status_class = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $flag = trim($_POST['flag'] ?? '');
    $correct_flag = 'WebCTF{h1dd3n_3nc0d1ng}';
    if ($flag === $correct_flag) {
        $message = 'Correct flag! Challenge completed.';
        $status_class = 'success';
        header('Refresh: 5; url=/challenges.php');
    } else {
        $message = 'Incorrect flag. Try again.';
        $status_class = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/stage2.css">
    <link rel="shortcut icon" href="/assets/image/terminal.png" type="image/x-icon">
    <title>Hidden Encoding | Challenge</title>
</head>
<body>

    <div class="container">
        <h1>HIDDEN ECODING</h1>
        <p>Complete the challenge first, then submit</p>
        <p class="secondp">the flag you discovered.</p>
        <div class="starting">
            <button onclick="start2()">START CHALLENGE ↗</button>
        </div>
        <hr>
        <div class="flag">
            <h3>FLAG</h3>
            <?php if (!empty($message)): ?>
                <div class="feedback-message <?php echo $status_class; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            <form action="stage2.php" method="post">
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