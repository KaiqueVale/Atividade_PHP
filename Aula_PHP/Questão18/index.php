<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php

    $var_existe = 5;
    $var_nao_existe; 
    $var_nula = null;
    $var_vazia = "";

    print "\$var_existe: "; 
    var_dump(isset($var_existe));
    print "<br>";

    print "\$var_nao_existe: ";
    var_dump(isset($var_nao_existe)); 
    print "<br>";
    
    print "\$var_nula: ";
    var_dump(isset($var_nula)); 
    print "<br>";

    print "\$var_existe (5): ";
    var_dump(empty($var_existe)); 
    print "<br>";

    print "\$var_vazia (\"\"): "; 
    var_dump(empty($var_vazia));
    print "<br>";

    print "\$var_nula (null): "; 
    var_dump(empty($var_nula)); 
    print "<br>";

    print "0: "; 
    var_dump(empty(0)); 

?>

</body>
</html>