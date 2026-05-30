<?php 
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $email = $_POST["email"];
        $filterem = filter_var($email, FILTER_SANITIZE_EMAIL);

        echo "The email $filterem was submitted";
        exit;
    }
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/simpledotcss/simple.min.css">
    <title>Document</title>
</head>
<body>
    <h3>Please submit the form</h3>
    <form action="" method="POST">
        <label for="">Email</label>
        <input type="email" name="email">
        <button>Submit</button>
    </form>
</body>
</html>