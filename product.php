<?php
$user = "Rainier";
$greet;

if ($user == "Rainier"){
    $greet = "Welcome back, " .$user;
}

$product = "Coffee";
$cost = 110;
$total = array();

for ($counter = 1; $counter <= 10; $counter++){
    $subtotal = $cost * $counter;
    $discount = ($cost / 100) * ($counter * 4);
    $total += array($counter => ($subtotal - $discount));
};
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>

    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php require "includes/header.php"?>

    <p><?= $greet?></p>

    <h2><?= $product ." DISCOUNT"?></h2>

    <table>
        <tr>
            <th>Packs</th>
            <th>Price</th>
        </tr>
        <?php foreach ($total as $quantity => $price) { ?>
            <tr>
                <td><?= $quantity ."pack" ?></td>
                <td><?= $price ?></td>
            </tr>
        <?php } ?>
    </table>
    <?php include "includes/footer.php"?>
    
</body>
</html>