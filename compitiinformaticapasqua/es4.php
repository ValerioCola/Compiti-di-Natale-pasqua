<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $a = [1, 2, 3, 4, 5, 6];
    $somma = 0;
    foreach (%a as $n) {
        $somma += $n;
        echo $somma;
    }
?>
</body>
</html>