<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $a = [10, 20, 30, 40, 50];
    foreach ($a as $ind => $val) {
        if ($ind % 2 == 0) {
            echo $val
        }
    }
?>
</body>
</html>