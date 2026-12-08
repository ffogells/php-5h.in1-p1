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
        echo ""
    ?>
</body>
</html>