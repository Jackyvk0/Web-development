<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "includes/db.php";

$voornaam = htmlspecialchars($_POST['voornaam'] ?? '');
$achternaam = htmlspecialchars($_POST['achternaam'] ?? '');
$email = htmlspecialchars($_POST['email'] ?? '');

$cart = $_SESSION['winkelwagen'] ?? [];
$besteldeProducten = [];
$totaalBedrag = 0;

if (!empty($cart)) {
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $stmt = $pdo->prepare("SELECT * FROM producten WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $productenUitDb = $stmt->fetchAll();

    foreach ($productenUitDb as $product) {
        $aantal = (int) ($cart[$product['id']] ?? 0);
        if ($aantal > 0) {
            $subtotaal = $product['prijs'] * $aantal;
            $totaalBedrag += $subtotaal;
            $besteldeProducten[] = [
                'naam' => $product['naam'],
                'aantal' => $aantal,
                'subtotaal' => $subtotaal,
            ];
        }
    }

    // Maak de winkelwagen leeg nadat de bestelling is opgehaald
    unset($_SESSION['winkelwagen']);
}
?>
<?php include "includes/header.php"; ?>

<h2>Bedankt, <?php echo $voornaam; ?>!</h2>

<?php if (empty($besteldeProducten)): ?>
    <p>Er zijn geen bestelde producten gevonden. <a href="index.php">Terug naar beginscherm</a>.</p>
<?php else: ?>
    <p>Je bestelling is ontvangen.</p>

    <ul>
        <?php foreach ($besteldeProducten as $item): ?>
            <li>
                <strong><?php echo htmlspecialchars($item['naam']); ?></strong>
                &ndash; <?php echo (int) $item['aantal']; ?>x
                (&euro; <?php echo number_format($item['subtotaal'], 2, ',', '.'); ?>)
            </li>
        <?php endforeach; ?>
    </ul>

    <p>
        <strong>Totaal: &euro; <?php echo number_format($totaalBedrag, 2, ',', '.'); ?></strong>
    </p>
<?php endif; ?>

<a href="index.php">&larr; Terug naar beginscherm</a>

<?php include "includes/footer.php"; ?>