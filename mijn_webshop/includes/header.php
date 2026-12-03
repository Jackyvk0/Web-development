<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$winkelwagenAantal = array_sum($_SESSION['winkelwagen'] ?? []);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>👾 Gamehoek</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div id="container">
        <div id="header">
            <h1>De Gamehoek</h1> 
            <ul id="menu">
                <li><a href="index.php">Producten</a></li>
                <li><a href="overons.php">Over ons</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="bestellen.php">Winkelwagen (<?php echo (int) $winkelwagenAantal; ?>)</a></li>
            </ul>
        </div>