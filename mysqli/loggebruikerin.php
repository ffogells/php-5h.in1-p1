<?php include("credentials.php"); include("databaseConnectie.php"); include("../php/functions.php") ?>
<?php
    session_start();
    $_SESSION["naam"] = $_POST["gebruikersnaam"];
    $_SESSION["wachtwoord"] = $_POST["wachtwoord"];
    $query = "SELECT * FROM gebruikers WHERE gebruikersnaam = '$naam' LIMIT 1";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ingelogd of niet</title>
</head>
<body>
    <?php
        if (!$resultaat = mysqli_qeury($connectie,$query)) {
            $boodschap .= " query \"$query\" is mislukt! "
        }
        mysqli_close($connectie);
    ?>
</body>
</html>