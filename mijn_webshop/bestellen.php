 <!-- De header/voorkant van de tekst is Gamehoek -->
<?php
include "includes/db.php";
// Welk product wordt besteld? bestellen.php?id=1
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
?>
<?php include "includes/header.php"; ?>
        </div>
<h2>Bestellen: <?php echo $product['naam']; ?></h2>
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
                <form action="bedankt.php" method="post" class="formulier">
                    <input type="hidden" name="product_id" value="<?php echo$product['id']; ?>">

                <input type="submit" value="Bestelling plaatsen" class="knop">
            </div>
         <!-- Onzichtbaar veld: stuurt mee welk product besteld wordt -->
        </div>

        <!-- De algemene voorwaarden en de copyright -->
<?php include "includes/footer.php"; ?>
