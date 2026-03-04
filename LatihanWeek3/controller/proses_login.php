<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../login.php");
    exit;
}

$username = isset($_POST['username']) ? $_POST['username'] : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($username == "admin" && $password == "123") {

    $_SESSION['login'] = true;
    $_SESSION['user']  = $username;

    if (isset($_POST['remember'])) {
        setcookie('id_user', $username, time() + 3600, "/");
        $key = hash('sha256', $username);
        setcookie('key', $key, time() + 3600, "/");
    }

    header("Location: ../index.php");
    exit;

} else {
    header("Location: ../login.php?error=1");
    exit;
}