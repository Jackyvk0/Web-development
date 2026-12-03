<?php
include "includes/db.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Haal de winkelwagen op uit de sessie
$cart = $_SESSION['winkelwagen'] ?? [];
$productenInWinkelwagen = [];
$totaalBedrag = 0;

// Als er items in de winkelwagen zitten, haal deze veilig op uit de database
if (!empty($cart)) {
    $ids = array_keys($cart);
    // Maak placeholders voor de SQL IN query (bijv. "?, ?, ?")
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $stmt = $pdo->prepare("SELECT * FROM producten WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $productenInWinkelwagen = $stmt->fetchAll();
}
?>
<?php include "includes/header.php"; ?>

<div id="content">
    <a href="index.php">&larr; Terug naar beginscherm</a>

    <h2>Je Bestelling Overzicht</h2>

    <?php if (empty($productenInWinkelwagen)): ?>
        <p>Je winkelwagen is momenteel leeg. <a href="index.php">Bekijk hier onze producten</a>.</p>
    <?php else: ?>
        <!-- Overzicht van de te bestellen producten -->
        <table class="winkelwagen-tabel" style="width: 100%; margin-bottom: 20px; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #ccc; text-align: left;">
                    <th>Product</th>
                    <th>Aantal</th>
                    <th>Prijs per stuk</th>
                    <th>Subtotaal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productenInWinkelwagen as $product): 
                    $aantal = $cart[$product['id']];
                    $subtotaal = $product['prijs'] * $aantal;
                    $totaalBedrag += $subtotaal;
                ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td><?php echo htmlspecialchars($product['naam']); ?></td>
                        <td><?php echo (int) $aantal; ?></td>
                        <td>&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></td>
                        <td>&euro; <?php echo number_format($subtotaal, 2, ',', '.'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align: right; font-weight: bold; padding-top: 10px;">Totaalbedrag:</td>
                    <td style="font-weight: bold; padding-top: 10px;">&euro; <?php echo number_format($totaalBedrag, 2, ',', '.'); ?></td>
                </tr>
            </tfoot>
        </table>

        <h3>Gegevens invullen</h3>

        <!-- Formulier om de bestelling definitief te plaatsen -->
        <form action="bedankt.php" method="post" class="formulier">
            <div class="detail">
                <div class="veld">
                    <label for="voornaam">Voornaam</label>
                    <input type="text" id="voornaam" name="voornaam" placeholder="Bijvoorbeeld: André" required>
                </div>

                <div class="veld">
                    <label for="achternaam">Achternaam</label>
                    <input type="text" id="achternaam" name="achternaam" placeholder="Bijvoorbeeld: Jansen" required>
                </div>

                <div class="veld">
                    <label for="email">E-mailadres</label>
                    <input type="email" id="email" name="email" placeholder="naam@voorbeeld.nl" required>
                </div>

                <div class="veld">
                    <input type="checkbox" id="voorwaarden" name="voorwaarden" required>
                    <label for="voorwaarden">Ik ga akkoord met de voorwaarden</label>
                </div>

                <input type="submit" value="Bestelling plaatsen" class="knop">
            </div>
        </form>
    <?php endif; ?>
</div>

<?php include "includes/footer.php"; ?>