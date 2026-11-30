<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bewerk de leerling</title>
    <?php include("credentials.php"); include("databaseConnectie.php"); include("../php/functions.php"); ?>
    <?php
        $leerlingid = $_GET["id"];
        $query = "SELECT * FROM leerlingen WHERE id='$leerlingid'";
        
        if (!$resultaat = mysqli_query($connectie,$query)) {
            $boodschap .= " query \"$query\" is mislukt! "
        } else {
            while ($rij = mysqli_fetch_assoc($resultaat)) {
                $vooraam = $rij["voornaam"];
                $achternaam = $rij["achternaam"];
                $geslacht = $rij["geslacht"];
                $profiel = $rij["profiel"];
                $geboortedatum = $rij["geboortedatum"];
            }
        }
    ?>
</head>
<body>
    
</body>
</html>