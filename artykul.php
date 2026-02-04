<?php
$conn = new mysqli('localhost','root','','systemlogowania');
$id = $_GET["id"];
$zap = "SELECT * FROM `artykuly` WHERE id = $id";
$odp = mysqli_query($conn, $zap);
 while($artykul = $odp->fetch_assoc()) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="main.php">powróć do strony głównej</a><br><br><br>
<a href="edycja.php"></a>
<?php

    echo "
    tytuł: $artykul[tytul]<br>
    id: $artykul[id]<br>
    opis: $artykul[opis]<br>
    <a href='edycja.php?id=$artykul[id]'>edytuj</a>
    <a href='usun.php?id=$artykul[id]'>usuń</a> <br>
    <a href='artykul.php?id=$artykul[id]'>Czytaj więcej</a>

    <br><br><br><br>
    
    
    
    
    
    
    ";
  }
 
?>
</body>
</html>

