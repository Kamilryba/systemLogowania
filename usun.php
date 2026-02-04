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
    <form action="usun.php?id=<?php echo "$artykul[id]"?>" method="POST">
    <h1>CZY NAPEWNO CHCESZ USUNAĆ ARTYKUL JEZELI TAK COŚ WPISZ</h1>
    <input type="text" name="opis">
    <input type="submit" value="TAK">
    </form>
    <?php
    
if (isset($_POST["opis"])) {

        $zap = "DELETE FROM `artykuly` WHERE id = $id";
        mysqli_query($conn, $zap);
        echo "usunieto";
}else{
    echo "artykul nie istnieje lub zostal usuniety";
}
 }
    ?>
</body>
</html>

