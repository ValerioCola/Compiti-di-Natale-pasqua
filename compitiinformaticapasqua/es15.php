<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $a = [3, -2, 5, -1];
    foreach ($a as $ind => $val) {
        if ($val < 0) {
            $a [$ind] = 0;
        }
    }
?>
</body>
</html>