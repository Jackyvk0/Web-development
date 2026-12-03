<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "includes/db.php";

// Het id uit de link: detail.php?id=2 geeft product 2
$id = $_GET['id'] ?? 0;

// Haal het product met dit id uit de database
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
?>
<?php include "includes/header.php"; ?>

<a href="index.php">&larr; Terug naar beginscherm</a>


<?php if ($product) { ?>
<div class="detail">
    <img src="images/<?php echo htmlspecialchars($product['afbeelding']); ?>" alt="<?php echo htmlspecialchars($product['naam']); ?>">
    <div class="info">
        <h2><?php echo htmlspecialchars($product['naam']); ?></h2>
        <p class="prijs">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>
        <p><?php echo nl2br(htmlspecialchars($product['omschrijving'])); ?></p>
        
        <form action="toevoegen_winkelwagen.php" method="post">
            <input type="hidden" name="product_id" value="<?php echo (int) $product['id']; ?>">
            <label for="aantal">Aantal:</label>
            <input type="number" id="aantal" name="aantal" value="1" min="1" max="99" required>
            <button type="submit" class="knop">In winkelwagen</button>
        </form>
    </div>
</div>
<?php if (isset($_GET['toegevoegd']) && $_GET['toegevoegd'] === '1'): ?>
    <p class="melding">Het product is in je winkelwagen geplaatst.</p>
<?php endif; ?>
<?php } else { ?>
    <p>Dit product bestaat niet.</p>
<?php } ?>

<?php include "includes/footer.php"; ?>