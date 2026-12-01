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
            $boodschap .= " query \"$query\" is mislukt! ";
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
    <form method="post" action="updateleerling.php">
        <p>Voornaam: <input type="text" size="20" name="voornaam" value="<?php echo $voornaam; ?>"></p>
        <p>Achternaam: <input type="text" size="20" name="achternaam" value="<?php echo $achternaam; ?>"></p>
        <p>Geslacht: 
            <input type="radio" name="geslacht" value="1" <?php if($geslacht == 1) echo "checked"; ?>>Mannelijk
            <input type="radio" name="geslacht" value="0" <?php if($geslacht == 0) echo "checked"; ?>>Vrouwelijk
        </p>
        <p>Profiel: 
            <select name="profiel">
                <option <?php if ($profiel == "NT") echo "selected"; ?>>NT</option>
                <option <?php if ($profiel == "NG") echo "selected"; ?>>NG</option>
                <option <?php if ($profiel == "EM") echo "selected"; ?>>EM</option>
                <option <?php if ($profiel == "CM") echo "selected"; ?>>CM</option>
            </select>
        </p>
        <p>Geboortedatum: <input type="date" name="geboortedatum" value="<?php echo $geboortedatum; ?>"></p>
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <p><input type="submit" value="Vestuur"></p>
    </form>
    <?php mysqli_close($connectie); ?>
</body>
</html>