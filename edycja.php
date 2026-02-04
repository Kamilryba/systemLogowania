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
    <form action="edycja.php?id=<?php echo "$artykul[id]"?>" method="POST">
        <label for="tytul">tytul:</label>
        <input type="text" name="tytul" value="<?php echo "$artykul[tytul]" ?>">
        <label for="opis">opis:</label>
        <input type="text" name="opis" value="<?php echo "$artykul[opis]" ?>">
        <input type="submit">
    </form>
    <?php
    
if (isset($_POST["tytul"]) && isset($_POST["opis"])) {
    $tytul = $_POST["tytul"];
    $opis = $_POST["opis"];
    if (!empty($tytul)&&!empty($opis)) {
        $zap = "UPDATE `artykuly` SET `tytul`='$tytul',`opis`='$opis' WHERE id = $id";
        mysqli_query($conn, $zap);
        echo "zapisano zmiane";
    }else{
        echo "prosze nowy tytul i opis";
    }
}
 }
    ?>
</body>
</html>

