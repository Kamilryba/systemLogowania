<?php
$conn = new mysqli('localhost','root','','systemlogowania');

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

    $zap = "SELECT * FROM `artykuly` WHERE 1";
    $odp = mysqli_query($conn, $zap);
    while($artykul = $odp->fetch_assoc()) {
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

