<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Leerlign bewerkt</title>
    <?php 
        include("credentials.php"); include("databaseConnectie.php"); include("../php/functions.php"); 
        $id = $_POST["id"];
        $voornaam = $_POST["voornaam"];
        $achternaam = $_POST["achternaam"];
        $geslacht = $_POST["geslacht"];
        $profiel = $_POST["profiel"];
        $geboortedatum = $_POST["geboortedatum"];

        $query = "UPDATE leerlingen SET
        voornaam = '$voornaam',
        achternaam = '$achternaam',
        geslacht = '$geslacht',
        profiel = '$profiel',
        geboortedatum = '$geboortedatum',
        WHERE id = '$id'";
    ?>
</head>
<body>
    <?php
        if (!$resultaat = mysqli_query($connectie,$query)) {
            $boodschap .= " query \"$query\" is mislukt! "
        } else {// niet af
            echo $voornaam." ".$achternaam." is aangepast in de database.<br>\n
            <a href=\"toevoegen-leerling.php\">Een nieuwe leerling toevoegen</a><br>\n
        }
    ?>
</body>
</html>