<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php

    $numero = 2;
    $String = "2";

    print "2 == '2' valor igual?: ";
    var_dump($numero == $String);
    print "<br>";

    print "2 === '2' valor e tipos iguais?: ";
    var_dump($numero === $String);
    print "<br>";
    
    print "2 != '2' valor diferente?: ";
    var_dump($numero != $String);
    print "<br>";

    print "2 !== '2' valor ou tipo diferente?: ";
    var_dump($numero !== $String);
    


    ?>
</body>
</html>