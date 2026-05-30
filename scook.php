<?php

if($_SERVER['REQUEST_URI'] === '/favicon.io'){
    exit;
}

session_start();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    setcookie('user', $_POST['name'], time() + 3600, '/');

}

$hasCookie = isset($_COOKIE['user']);

if(!$hasCookie){
    $welcomeMessage = "Welcome back, user!";
} else {
    $welcomeMessage = "Welcome back, " . htmlspecialchars($_COOKIE['user']);
}

if(!isset($_SESSION['visits'])){
    $_SESSION['visits'] = 1;
} else {
    $_SESSION['visits']++;
};

$visitsMEssage = "This is your " . $_SESSION['visits'] . " visit.";

?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/simpledotcss/simple.min.css">
    <title>Cookie Session</title>
</head>
<body>
    <?php if(!$hasCookie): ?>
        <form action="" method="POST">
            <label for="">Your name: </label>
            <input type="text" name="name">
            <button>Track</button>
        </form>
    <?php endif; ?>
    <p><?= $welcomeMessage ?></p>
    <p><?= $visitsMEssage ?></p>
</body>
</html>

