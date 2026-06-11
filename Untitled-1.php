<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
    $pripojeni = new mysqli(
    "localhost",
    "root",
    "",
    "01_eshop"
);
    $v = $pripojeni->query("select * from zakaznik");
    $pole = $v->fetch_assoc();
    echo "<h1>";
    while($radek = $v->fetch_assoc()) {
    echo $radek["jmeno"] ." ". $radek['prijmeni'] ." ". $radek['email'] ." ". $radek['telefoni_cislo'] . "<br>";
    echo "<br>";
    }
        echo " </h1>"; 


?>
</body>
</html>