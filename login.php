<?php

session_start();

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username === 'root' && $password === 'root123') {

    session_regenerate_id(true);
    $_SESSION['logged_in'] = true;
    header("Location: page.php");
    exit;

}

echo "<script>
    alert('Invalid username or password');
    window.location.href = 'index.html';
</script>";

exit;

?>