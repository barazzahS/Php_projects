<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    function myTest(){
        static $x = 0;
       ##echo "<p>" . $x . "</p>";
        echo "<p> $x </p>";
        $x++;
    }
    myTest(); // Output: 0
    myTest(); // Output: 1
    myTest(); // Output: 2
    ?>
</body>
</html>