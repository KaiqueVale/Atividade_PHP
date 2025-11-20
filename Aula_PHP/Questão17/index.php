<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php

    $booleano = true;
    $para_int = (int) $booleano;
    $para_string = (string) $booleano;
    $para_float = (float) $booleano;

    print "Original (true): "; 
    var_dump($booleano);
    print "<br>";

    echo "Para int: "; 
    var_dump($para_int);
    print "<br>";

    echo "Para string: "; 
    var_dump($para_string);
    print "<br>";

    echo "Para float: "; 
    var_dump($para_float);

?>
</body>
</html>