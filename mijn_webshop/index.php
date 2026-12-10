<?php
include "includes/db.php";
// Haal alle producten uit de database
$producten = $pdo->query("SELECT * FROM producten")->fetchAll();
// var_dump($producten);
?>
<?php include "includes/header.php"; ?>

<div id="content">
<h2>Populair</h2>
<div class="producten">

<!-- Alle producten vanuit de database op de index pagina, met naam, foto, prijs en bekijk knop naar het product -->
<?php foreach ($producten as $product) { ?>
    <div class="product <?php if ($product['voorraad'] == 0) { echo 'uitverkocht'; } ?>">
        <img src="images/<?php echo $product["afbeelding"]; ?>" alt="<?php echo $product["naam"]; ?>">
        <h3><?php echo $product["naam"]; ?></h3>
        <p class="prijs">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>
        <a href="detail.php?id=<?php echo $product['id']; ?>" class="knop">Bekijk</a>
    </div>
<?php } ?>

</div>

<div class="kraskaart">
    <p class="code">🎉 CSS10 = 10% korting!</p>
    <div class="kraslaag">Kras hier met je muis</div>
</div>



<?php include "includes/footer.php"; ?>