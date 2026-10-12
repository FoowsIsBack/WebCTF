<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="shortcut icon" href="/assets/image/1.png" type="image/x-icon">
    <title>Login Page</title>
</head>
<body>

<div class="container">
    <div class="title">
        <h4>DAVE_OS</h4>
        <p><span class="circle">●</span> ONLINE</p>
    </div>
    <h1>LOCAL PORTAL</h1>
    <form action="/challenge1/login.php" method="POST">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" placeholder="Username" required>
        <br>
        <br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" placeholder="Password" required>
        <div class="shower">
            <input type="checkbox" id="showPassword">
            <label for="showPassword">Show Password</label>
        </div>
        <div class="clicker">
            <button type="submit">LOGIN</button>
        </div>
    </form>
</div>
    
    <script src="/assets/js/showPass.js"></script>
    <!-- <script src="/assets/js/script.js"></script> -->

</body>
</html>