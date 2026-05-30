<?php

$pageTitle = "Dynamic PHP Page";

date_default_timezone_set('America/New_York');

$currentTime = date('h:i:s A');

?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
</head>
<body>
    <h1>Welcome the Current Server Time is: <?= $currentTime ?></h1>
    <table>
        <thead>
            <tr>
                <td><strong>Key</strong></td>
                <td><strong>Value</strong></td>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_SERVER as $key => $value): ?>
                <tr>
                    <td><?= $key ?></td>
                    <td><?= $value ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>