<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    

<?php

?>

<form method="post" action="">
    <h3>Agenda Estudantil</h3>

    Nome: <input type="text" name="nome"><br><br>
    Idade: <input type="number" name="idade"><br><br>
    Compromisso:<br>
    <textarea name="compromisso"></textarea><br><br>

    <button type="submit">Salvar</button>
</form>

<?php
if ($_POST) {
    echo "<h3>Dados recebidos:</h3>";
    echo "Nome: " . $_POST['nome'] . "<br>";
    echo "Idade: " . $_POST['idade'] . "<br>";
    echo "Compromisso: " . $_POST['compromisso'] . "<br>";
}
?>

</body>
</html>
</body>
</html>