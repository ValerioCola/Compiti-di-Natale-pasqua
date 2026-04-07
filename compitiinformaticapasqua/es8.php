<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $a = [4, 9, 2, 7];
    $m = $a[0];
    foreach ($a as $n) {
        if ($n > $m){
            echo $m;
        }
    }
?>
</body>
</html>