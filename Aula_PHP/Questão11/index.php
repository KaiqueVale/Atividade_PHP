<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php

    $turma = [ ["nome" => "kaique", "notas" => [5.0, 9.0]] , ["nome" => "leticia", "notas" => [9.0, 9.0]] ];

    $nota_leticia = $turma[1]["notas"][1];

    print "Nome da primeira aluna: " . $turma[1]["nome"];
    print "<br>";

    print "Primeira nota da leticia: $nota_leticia";



    


    ?>
</body>
</html>