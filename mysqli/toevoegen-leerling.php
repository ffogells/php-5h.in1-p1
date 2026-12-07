<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Voeg een leerling toe</title>
</head>
<body>
    <form method="post" action="toevoegen-leerling-result.php">
        <p>Voornaam: <input type="text" size="20" name="voornaam"></p>
        <p>Achternaam: <input type="text" size="20" name="achternaam"></p>
        <p>Geslacht: 
            <input type="radio" name="geslacht" value="1" checked>Mannelijk
            <input type="radio" name="geslacht" value="0">Vrouwelijk
        </p>
        <p>Profiel: 
            <select name="profiel">
                <option>NT</option>
                <option>NG</option>
                <option>EM</option>
                <option>CM</option>
            </select>
        </p>
        <p>Geboortedatum: <input type="date" name="geboortedatum"></p>
        <p><input type="submit" value="Vestuur"></p>
    </form>
</body>
</html>