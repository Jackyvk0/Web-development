<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Gamehoek + de titel van het spel -->
    <title>📺De GameHoek | Grand Theft Auto VI, PS5</title>
    <link rel="stylesheet" href="css/style.css" </head>

<body>
    <div id="container">

        <!-- De header/voorkant van de tekst is Gamehoek -->
        <div id="header">
<?php include "includes/header.php"; ?>
        </div>

        <div id="content">

            <!-- Als je hierop klikt, ga je terug naar het beginpagina -->
            <a href="index.php">&larr; Terug naar begin pagina</a>

            <div class="detail">

                <!-- Maak de foto gta 6 voor de ps5, en als de foto niet getoont kan worden, laat gta6voordeps5 zien -->
                <img src="images/gta6_ps5.webp" alt="Gta6voordeps5">
                <div class="info">
                    <!-- De tekst boven de foto van het spel -->
                    <h2>Grand Theft Auto VI</h2>
                    <!-- De prijs -->
                    <p class="prijs">&euro; 79.99</p>
                    <!-- Beschrijving -->
                    <p>Grand Theft Auto VI is de nieuwste en grootste entree in de GTA serie.</p>
                    <!-- Als je hierop klikt, ga je naar de bestel pagina -->
                    <a href="bestellen.php" class="knop">Bestellen</a>
                </div>
            </div>

            <!-- De algemene voorwaarden en de copyright -->
<?php include "includes/footer.php"; ?>
        </div>
</body>

</html>