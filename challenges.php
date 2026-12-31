<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/challenges.css">
    <link rel="shortcut icon" href="/assets/image/terminal.png" type="image/x-icon">
    <title>WebCTF - Challenge Hub | List</title>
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
        <div class="starting">
            <div class="starting1">
                <h1>Challenges</h1>
                <p>Test your hacking skills, exploit vulnerabilities on target labs, and submit flags.</p>
            </div>
            <!-- <div class="scoreBoard">
                <div class="solveLabs">
                    <p>SOLVED LABS</p>
                    <p class="record">0 / 3</p>
                </div>
                <div class="totalScore">
                    <p>TOTAL SCORE</p>
                    <p class="record">0 PTS</p>
                </div>
            </div> -->
        </div>
        <div class="tasks">
            <div class="listTasks">
                <button class="cat_listing active" data-category="all">All Labs</button>
                <button class="cat_listing" data-category="Web Security">Web Security</button>
                <button class="cat_listing" data-category="Vulnerability Research">Vulnerability Research</button>
                <button class="cat_listing" data-category="Pentesting">Pentesting</button>
            </div>
            <div class="searchTasks">
                <form>
                    <input type="text" id="search" placeholder="Search lab or vulnerability...">
                </form>
            </div>
        </div>
        <div class="challenges_card">
            <div class="challenges_card2" data-category="Web Security">
                <div class="category">
                    <p>Web Security</p>
                    <p class="easy">Easy</p>                
                </div>
                <div class="card_description">
                    <h3>Hidden Encoding</h3>
                    <p>Something is hidden inside this strange looking string. It may seem random at first, but there is a pattern waiting to be discovered. Investigate the data, uncover how it was encoded, and recover the hidden flag.</p>
                </div>
                <div class="card_starting1">
                    <p>> > > ></p>
                    <button onclick="test2()">Start Lab »</button>
                </div>
            </div>
            <div class="challenges_card3" data-category="Vulnerability Research">
                <div class="category">
                    <p>Vulnerability Research</p>
                    <p class="easy">Easy</p>                
                </div>
                <div class="card_description">
                    <h3>Exposed Information</h3>
                    <p>The web application appears secure at first glance, but some information has been accidentally left exposed. Investigate the application, discover what was overlooked, and use the information to uncover the hidden flag.</p>
                </div>
                <div class="card_starting">
                    <p>> > > ></p>
                    <button id="soonOpen">Coming Soon »</button>
                </div>
            </div>
            <div class="challenges_card1" data-category="Pentesting">
                <div class="category">
                    <p>Pentesting</p>
                    <p class="medium">Medium</p>                
                </div>
                <div class="card_description">
                    <h3>Password Cracking</h3>
                    <p>Put the login security to the test. Use password-cracking techniques and a wordlist to identify weak credentials, exploit the vulnerable login, gain access to the target account, and uncover the hidden flag within the application.</p>
                </div>
                <div class="card_starting1">
                    <p>> > > ></p>
                    <button onclick="test1()">Start Lab »</button>
                </div>
            </div>
        </div>
        <footer>
            <p>© 2026 WebCTF</p>
            <span class="status">
                <span class="status_circle">•</span> Online
            </span>
        </footer>
    </div>

    <script src="/assets/js/challenges.js"></script>
    <script src="/assets/js/nextPage.js"></script>
    
</body>
</html>