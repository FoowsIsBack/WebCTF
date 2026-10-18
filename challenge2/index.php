<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/stage2Index.css">
    <link rel="shortcut icon" href="/assets/image/terminal.png" type="image/x-icon">
    <title>Hidden Encoding</title>
</head>
<body>

    <div class="container">
        <h2>Challenge File</h2>
        <p>Something is hidden inside this strange looking string. Investigate the data, uncover how it was encoded, and recover the hidden flag.</p>
        <div class="file_info">
            <span class="file_icon">📄</span>
            <div>
                <strong>payload.txt</strong>
                <p>Text Document · TXT</p>
            </div>
                <span class="file_status">Available</span>
            </div>
            <div class="downloader">
                <a class="download_btn">Download File</a>
            </div>
        </div>
    </div>
    
    <script>
        console.log("%c[HINT]: Need the file locally?", "color: rgb(202, 138, 4); font-weight: 600;");
        console.log("Try fetching: http://domain.com/{path_file}/Pr1v4t3/payload.txt via curl -O");
    </script>
    
</body>
</html>