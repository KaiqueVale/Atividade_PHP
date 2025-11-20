<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php

    $Atividade_feita = true;
    $Professor_disponivel = false;

    $posso_entregar = $Atividade_feita && $Professor_disponivel;
    print "Posso entregar a atividade para o professor Renato? (&&): ";
    var_dump($posso_entregar);
    print "<br>";

    $Enviar_saladeaula = $Atividade_feita || $Professor_disponivel;
    print "Posso enviar a atividade no class? (||): ";
    var_dump($Enviar_saladeaula);
    print "<br>";

    $Professor_indisponivel = !$Professor_disponivel;
    print "Professor indisponivel (!): ";
    var_dump($Professor_indisponivel);


    ?>
</body>
</html>