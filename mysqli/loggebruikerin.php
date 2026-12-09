<?php include("credentials.php"); include("databaseConnectie.php"); include("../php/functions.php") ?>
<?php
    session_start();
    $_SESSION["naam"] = $_POST["gebruikersnaam"];
    $_SESSION["wachtwoord"] = $_POST["wachtwoord"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>
    <?php
        echo "<h2>Welkom ".$_SESSION["naam"]."<h2>\n";
        echo "<p>Je hebt het volgende wachtwoord: ".$_SESSION["$wachtwoord"]."<p>\n";
    ?>
</body>
</html>