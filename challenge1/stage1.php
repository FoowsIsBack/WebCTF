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
            <button onclick="start1()">START CHALLENGE  ↗</button>
        </div>
        <hr>
        <div class="flag">
            <h3>FLAG</h3>
            <form action="stage1.php" method="post">
                <input type="text" placeholder="CTF{enter_your_flag_here}">
                <div class="submitFlag">
                    <button type="submit">SUBMIT FLAG</button>
                </div>
            </form>
        </div>
    </div>
    
    <script src="/assets/js/nextPage.js"></script>
</body>
</html>