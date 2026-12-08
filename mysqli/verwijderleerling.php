<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Leerling verwijderd</title>
    <?php include("credentials.php"); include("databaseConnectie.php"); include("../php/functions.php"); ?>
    <?php 
        $id = $_POST["id"];
        if ($_POST["bevestiging"] == "1") {
            $query = "DELETE FROM leerlingen WHERE id=\"$id\"";
        } 
    ?>
</head>
<body>
    <?php
        if (!$resultaat = mysqli_query($connectie,$query)) {
            $boodschap .= " query \"$query\" is mislukt! ";
        } else {
            echo "De leerling is verwijderd uit de database <br>\n";
            echo "<a href=\"bewerkoverzicht.php\"> Nog een leerling bewerken</a><br>\n";
            echo "<a href=\"lezen-leerlingen.php\">Terug naar het overzicht</a><br>\n";
        }
        mysqli_close($connectie);
    ?>
</body>
</html>