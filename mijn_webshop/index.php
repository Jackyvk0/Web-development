<?php
include "includes/db.php";
// Haal alle producten uit de database
$producten = $pdo->query("SELECT * FROM producten")->fetchAll();
// var_dump($producten);
?>
<?php include "includes/header.php"; ?>

    </div>
    <!-- Tekst dat aan geeft de populaire producten van nu -->
    <div id="content">
      <h2>Populair</h2>


      <div class="producten">

      <!-- Variable met alle producten op een rij -->
     <?php foreach ($producten as $product) { ?>
        <div class="product">
            <img src="images/<?php echo $product["afbeelding"]; ?>" alt="<?php echo $product["naam"]; ?>">
            <h3><?php echo $product["naam"]; ?></h3>
           <p class="prijs">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>
            <a href="detail.php?id=<?php echo $product['id']; ?>" class="knop">Bekijk</a>
        </div>
    <?php } ?>
    </div>

    <!-- De algemene voorwaarden en de copyright -->
<?php include "includes/footer.php"; ?>
