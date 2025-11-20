<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php

$globalVar = 10;

function testeEscopo() {
    $localVar = 5;
    echo "Local: $localVar<br>";

    global $globalVar;
    echo "Global dentro da função: $globalVar<br>";
}

testeEscopo();
echo "<hr>";

?>

</body>
</html>