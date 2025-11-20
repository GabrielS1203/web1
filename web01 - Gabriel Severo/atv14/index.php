<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    

<?php

function contador() {
    static $i = 0;
    $i++;
    echo "Contador: $i<br>";
}

contador();
contador();
contador();
echo "<hr>";

?>

</body>
</html>