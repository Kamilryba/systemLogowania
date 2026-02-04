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

    <form action="dodaj.php" method="POST">
        <label for="tytul">tytul:</label>
        <input type="text" name="tytul">
        <label for="opis">opis:</label>
        <input type="text" name="opis">
        <input type="submit">
    </form>
    <?php
    
if (isset($_POST["tytul"]) && isset($_POST["opis"])) {
    $tytul = $_POST["tytul"];
    $opis = $_POST["opis"];
    if (!empty($tytul)&&!empty($opis)) {
        $zap = "INSERT INTO `artykuly`( `tytul`, `opis`) VALUES ( '$tytul' ,'$opis')";
        mysqli_query($conn, $zap);
        echo "dodano artykul";
    }else{
        echo "prosze podać tytul i opis";
    }
}
    ?>
</body>
</html>

