<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php

   $Global = "estou fora da função";

   function testarEscopo() {
    $local = "estou dentro da função";

    print "Dentro da função (local): $local";
    print "<br>";

    global $Global;
    print "dentro da função (global): $Global";
    print "<br>";
   }

   testarEscopo();

   print "fora da função (global): $Global";


    ?>
</body>
</html>