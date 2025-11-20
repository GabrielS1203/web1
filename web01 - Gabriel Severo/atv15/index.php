<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    

<?php

class Carro {
    public $marca;
    public $modelo;

    public function dirigir() {
        return "O carro está em movimento!";
    }
}

$carro = new Carro();
$carro->marca = "bmw";
$carro->modelo = "320i";

echo $carro->dirigir();
echo "<hr>";

?>

</body>
</html>