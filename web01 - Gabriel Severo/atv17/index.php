<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    

<?php

$boolVar = true;
var_dump((int)$boolVar, (string)$boolVar, (float)$boolVar);
echo "<hr>";

$var1 = "";
$var2 = null;
$var3 = "Olá";

var_dump(isset($var1), empty($var1));
var_dump(isset($var2), empty($var2));
var_dump(isset($var3), empty($var3));
echo "<hr>";

$var4 = 0;
var_dump(isset($var4), empty($var4));
echo "<hr>";

?>

</body>
</html>