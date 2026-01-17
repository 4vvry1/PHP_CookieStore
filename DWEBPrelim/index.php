<?php 

    $user = "Juan";
    $pagbati = "Hello, " . $user;
    $offer = ["Cookies", 5, 10, 8];
    $reg_price = $offer[1] * $offer[2];
    $offer_price = $offer[1] * $offer[3];
    $saving = $reg_price - $offer_price;
?>

<!DOCTYPE html>
<html>
    <head>
        <link href="css/styles.css" rel="stylesheet">
        <title>Cookie Store</title>
    </head>
    <body>
        <?php require 'includes/header.php';?>
        <h2>Special Offer!</h2>
        <p><?= $pagbati?></p>
        <div class="circle">Save $<?= $saving?></div>
        <p>Buy <?= $offer[1]?> packs of <?= $offer[0]?> for $<?= $offer_price?><br>
        (Regular price is $<?= $reg_price?>)
        </p>
    </body>
</html>