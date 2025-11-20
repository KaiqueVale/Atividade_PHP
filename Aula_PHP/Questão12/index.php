<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php

   $frase = "Olá, Mundo!";

   print "frase original: $frase";
   print "<br>";

   print "frase usando strtouper: " . strtoupper($frase);
   print "<br>";
   
   print "frase usando strtolower: " . strtolower($frase);
   print "<br>";
   
   print "frase usando strlen: " . strlen($frase);
   print "<br>";
   
   print "frase usando str_replace: " . str_replace("Mundo", "Kaique", $frase );
   
   


    


    ?>
</body>
</html>