<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "includes/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = (int) ($_POST['product_id'] ?? 0);
    $aantal = max(1, (int) ($_POST['aantal'] ?? 1));

    // Controleer of het product echt in de database bestaat
    $stmt = $pdo->prepare("SELECT id FROM producten WHERE id = ?");
    $stmt->execute([$productId]);

    // Haal de product op als je het in je winkelwagen zet en geef het aantal aan
    if ($stmt->fetch()) {
        if (!isset($_SESSION['winkelwagen'])) {
            $_SESSION['winkelwagen'] = [];
        }

        if (isset($_SESSION['winkelwagen'][$productId])) {
            $_SESSION['winkelwagen'][$productId] += $aantal;
        } else {
            $_SESSION['winkelwagen'][$productId] = $aantal;
        }
    }
// Geef als een product toegevoegd is aan winkelwagen: winkelwagen(1) (Dus +1)
    header("Location: detail.php?id=" . $productId . "&toegevoegd=1");
    exit;
}

header("Location: index.php");
exit;