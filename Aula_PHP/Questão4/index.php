<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php

    $numero_string = "123.33";
    
    $int = (int) $numero_string;
    $float = (float) $numero_string;
    $bool = (bool) $numero_string;

    print "string original: ";
     var_dump($numero_string);
    print "<br>";

    print "para int: " ;
     var_dump($int);
    print "<br>";

    print "para float: " ;
     var_dump($float);
    print "<br>";

    print "para bool: " ;
     var_dump($bool);

    ?>
</body>
</html>