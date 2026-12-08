<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verwijderbevestiging</title>
    <?php include("credentials.php"); include("databaseConnectie.php"); include("../php/functions.php"); ?>
    <?php
        $id = $_GET["id"];
        $query = "SELECT * FROM leerlingen WHERE id='$id'";

        if (!$resultaat = mysqli_query($connectie,$query)) {
            $boodschap .= "Query \"$query\" id mislukt! ";
        } else {
            while ($rij = mysqli_fetch_assoc($resultaat)) {
                $voornaam = $rij["voornaam"];
                $achternaam = $rij["achternaam"];
                $geslacht = $rij["geslacht"];
                $profiel = $rij["profiel"];
                $geboortedatum = $rij["geboortedatum"];
            }
        }
    ?>
</head>
<body>
    <h2>Bevestiging verwijdering leerling</h2>
    <?php
        echo $voornaam." ".$achternaam."<br>\n";
        echo "profiel: ".$profiel." wordt verwijderd<br>\n";
    ?>
    <form method="post" action="verwijderleerling.php">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <input type="hidden" name="bevestiging" value="1">
        <p><input type="submit" value="verwijder"></p>
    </form>
    <a href="bewerkoverzicht.php">ga terug</a>
    <?php mysqli_close($connectie); ?>
</body>
</html>