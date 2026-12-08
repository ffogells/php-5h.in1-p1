<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Nieuwe gebruiker toegevoegd</title>
    <?php include("credentials.php"); include("databaseConnectie.php"); include("../php/functions.php"); ?>
    <?php
        $gebruiker = $_POST["gebruikersnaam"];
        $wachtwoord = $_POST["wachtwoord"];
        $hashedwachtwoord = password_hash($wachtwoord,PASSWORD_DEFAULT);
        $query = "INSERT INTO gebruikers (gebruikersnaam,hashedwachtwoord) VALUES ('$gebruiker','$hashedwachtwoord')";
    ?>
</head>
<body>
    <?php
        if (!$resultaat = mysqli_query($connectie,$query)) {
            $boodschap .= " query \"$query\" is mislukt!";
        } else {
            echo "$gebruiker is aangemaakt.<br>\n";
            echo "<a href='login.php'>Ga naar de inlogpagina</a><br>\n";
        }
        mysqli_close($connectie);
    ?>
</body>
</html>