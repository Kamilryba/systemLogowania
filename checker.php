<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checker</title>
</head>
<body>
<?php
$what = "what";
$test = 1;
    $admin1 = ["login1" =>"admin1","haslo1"=>"123",
    "login2" =>"admin2","haslo2"=>"1234",
    "login3" =>"admin3","haslo3"=>"12345",
    "login4" =>"admin4","haslo4"=>"123456",
    "login5" =>"admin5","haslo5"=>"1234567"];

    $login = $_POST["login"];
    $haslo = $_POST["haslo"];

for ($i=1; $i < sizeof($admin1)/2+1; $i++) { 
    $logins = "login";
    $haslos = "haslo";
    if ($login == $admin1[$logins."$i"] && $haslo == $admin1[$haslos."$i"]) {
        echo '<a href="main.php">potwierdzono kliknij tekst by contynuować</a>';
        break;
    }
}
    
        
?>
</body>
</html>