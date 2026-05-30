
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.simplecss.org/simple.min.css">
    <title>Foreach</title>
</head>
<body>
    <pre><?php 
            $categories = ['Programming', 'Business', 'Art', 'Self-Improv', 'History'];

            foreach($categories as $category){
                if($category === 'Business') break;
                var_dump($category);
            }
        ?>
    </pre>

    <ul>
        <?php foreach($categories as $category): ?>
            <li>
                <?= $category ?>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>