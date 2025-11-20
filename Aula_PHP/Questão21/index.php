<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php


    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST['nome'] ?? '';
        $email = $_POST['email'] ?? '';
        $data_compromisso = $_POST['data_compromisso'] ?? '';
        $compromisso = $_POST['compromisso'] ?? '';

        print "Compromisso Agendado!";
        print "Nome: $nome";
        print "E-mail: $email";
        print "Data: $data_compromisso";
        print "O que fazer: $compromisso";
    }
    ?>

    <form method="POST" action="">
        <h2>Agenda Estudantil</h2>
        
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required><br><br>

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" required><br><br>

        <label for="data_compromisso">Data do Compromisso:</label>
        <input type="date" id="data_compromisso" name="data_compromisso" required><br><br>

        <label for="compromisso">Compromisso:</label><br>
        <textarea id="compromisso" name="compromisso" rows="4" cols="50" required></textarea><br><br>

        <button type="submit">Agendar</button>
    </form>

</body>
</html>