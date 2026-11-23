<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SneakerSpot</title>
    <link rel="stylesheet" href="css/style.css" </head>

<body>


    <div id="container">

        <div id="header">
       <?php include "includes/header.php"; ?>
        </div>

        <div id="content">
            
            <h2>Onze sneakers</h2>

            <div class="producten">
                <div class="product">
                    <img src="images/airmax90.png" alt="Nike Air Max 90">
                    <h3>Nike Air Max 90</h3>
                    <p class="prijs">&euro; 149,99</p>
                    <a href="detail.php" class="knop">Bekijk</a>
                </div>


                <div class="product">
                    <img src="images/samba.jpg" alt="Adidas Samba">
                    <h3>Adidas Samba</h3>
                    <p class="prijs">&euro; 89,99</p>
                    <a href="addidasdetail.php" class="knop">Bekijk</a>
                </div>


                <div class="product">
                    <img src="images/newbalance550.png" alt="New Balance 550">
                    <h3>New Balance 550</h3>
                    <p class="prijs">&euro; 129,99</p>
                    <a href="nb550detail.php" class="knop">Bekijk</a>
                </div>



            </div>
         <?php include "includes/footer.php"; ?>
        </div>

</body>

</html>