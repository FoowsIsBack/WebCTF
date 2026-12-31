<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/home.css">
    <link rel="shortcut icon" href="/assets/image/terminal.png" type="image/x-icon">
    <title>WebCTF - Challenge Hub</title>
</head>
<body>

    <div class="container">
        <div class="nav">
            <div class="brand">
                <img src="/assets/image/terminal.png" alt="logo">
                <h2>WebCTF</h2>
            </div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="challenges.php">Challenges</a></li>
                <!-- <li><a href="about.php">About</a></li> -->
            </ul>
        </div>
        <div class="main_container">
            <div class="description1">
                <h1><span class="webTitle">WebCTF</span> Challenge Hub</h1>
                <p><span class="word1"><span class="circle">•</span> Web Security</span> <span class="word2"><span class="circle">•</span> Vulnerability Research</span>  <span class="word3"><span class="circle">•</span> Pentesting</span></p>
            </div>
            <div class="description2">
                <p>Test your skills. Find the hidden flags.</p>
            </div>
            <div class="clicker">
                <button onclick="goTest()">Explore Challenges</button>
            </div>
        </div>
        <footer>
            <p>© 2026 WebCTF</p>
            <span class="status">
                <span class="status_circle">•</span> Online
            </span>
        </footer>
    </div>

    <script src="/assets/js/nextPage.js"></script>
    
</body>
</html>