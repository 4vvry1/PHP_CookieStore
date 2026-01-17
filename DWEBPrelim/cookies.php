<?php
    $user = "Juan";
    $greet = "Hello, ";

    if (!empty($user)) {
        $greet = $greet .  $user;
    }
    $product = "Cookies";
    $cost = 10;

    $totals = [];
    for ($i = 1; $i <= 15; $i++) {
        $subtotal = $cost * $i;
        $discount = ($cost / 100) * ($i * 4);
        $totals += [$i => $subtotal - $discount];
    }
?>
<!DOCTYPE html>
<html>
    <head>
        <link href="css/styles.css" rel="stylesheet">
        <title>Cookie Store</title>
    </head>
    <body>
        <?php require 'includes/header.php';?>
        <p><?= $greet?></p>
        <h2><?= $product?> Discounts</h2>

        <table>
            <tr>
                <th>Packs</th>
                <th>Price</th>
            </tr>

            <?php foreach ($totals as $quantity => $price) {?>
                <tr>
                    <td><?= $quantity?> <?php echo $str = $quantity === 1 ? "pack" : "packs" ?></td>
                    <td>$<?= $price?></td>
                </tr>
            <?php }  ?>
        </table>
        <?php require 'includes/footer.php'?>
    </body>
</html>