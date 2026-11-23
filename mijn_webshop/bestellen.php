<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Gamehoek + de titel van het spel -->
    <title>📺De GameHoek | Bestellen</title>
    <link rel="stylesheet" href="css/style.css" </head>

<body>
    <div id="container">

        <!-- De header/voorkant van de tekst is Gamehoek -->
<?php include "includes/header.php"; ?>
        </div>

        <div id="content">

            <!-- Als je hierop klikt, ga je terug naar het beginpagina -->
            <a href="index.php">&larr; Terug naar begin pagina</a>

            <!-- Maak een veldje aan waar je je voornaam moet invullen -->
            <div class="detail">
                <div class="veld">
                    <label for="voornaam">Voornaam</label>
                    <input type="text" id="voornaam" name="voornaam" placeholder="Bijvoorbeeld: Andre" required>
                </div>

                <!-- Maak een veldje aan waar je je achternaam moet invullen -->
                <div class="veld">
                    <label for="achternaam">Achternaam</label>
                    <input type="text" id="achternaam" name="achternaam" required>
                </div>

                <!-- Maak een veldje aan waar je je e-mailadres moet invullen -->
                <div class="veld">
                    <label for="email">E-mailadres</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <!-- Maak een veldje aan waar je aangeeft hoeveel stuks je wilt van het product  -->
                <div class="veld">
                    <label for="aantal">Aantal</label>
                    <input type="number" id="aantal" name="aantal" min="1" max="5" value="1" required>
                </div>


                <!-- Maak een veldje waar je zegt dat je akkoord gaat met de voorwaarden -->
                <div class="veld">
                    <input type="checkbox" id="voorwaarden" name="voorwaarden" required>
                    <label for="voorwaarden">Ik ga akkoord met de voorwaarden</label>
                </div>

                <input type="submit" value="Bestelling plaatsen" class="knop">
            </div>
        </div>

        <!-- De algemene voorwaarden en de copyright -->
<?php include "includes/footer.php"; ?>
    </div>
</body>

</html>