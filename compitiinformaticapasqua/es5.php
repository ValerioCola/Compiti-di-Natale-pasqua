<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $a = [2, 4, 6, 8, 10];
    foreach ($a as $v) {
        if ($v %2){
            echo $v;
        }
    }
?>
</body>
</html>