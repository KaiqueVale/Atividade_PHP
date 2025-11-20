<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php

   class Carro {
    
    public $cor;

    public function buzinar(){
        return "bibibi";
    }
   }

   $meuCarro = new Carro();

   $meuCarro->cor = "azul";

   print "A cor do meu carro é: " . $meuCarro->cor;
   print "<br>";

   print "O carro faz: " . $meuCarro->buzinar();
  

    ?>
</body>
</html>