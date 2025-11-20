<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
   <?php

    $x = 15;
    $y = 10;

    print "X ($x) > Y ($y)? ";
    var_dump($x > $y);
    print "<br>";

    print "X ($x) <= Y ($y)? "; 
    var_dump($x <= $y);
    print "<br>";

    print "X é par? (X % 2 == 0)? "; 
    var_dump($x % 2 == 0); 
    print "<br>";

    print "Y é par? (Y % 2 == 0)? "; 
    var_dump($y % 2 == 0); 

?>

</body>
</html>