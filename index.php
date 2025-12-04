<?php
$user = "Rainier";
$pagbati = "Hello. " .$user;

$offer = [
    ["Espresso", 3, 110, 100],
    ["Americano", 4, 90, 75],
    ["Machiatto", 2, 120, 100],
    ["Macha", 5, 150, 135],
    ["Latte", 2, 110, 100]
];

$reg_price = $offer[0][1] * $offer[0][2];
$offer_price = $offer[0][1] * $offer[0][3];
$saving = $reg_price - $offer_price;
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
    <?php include "includes/header.php"?>

    <h2>MULTI-BUY OFFER</h2>
    <p><?= $pagbati?></p>
    <p><?="Save PHP" .$saving?></p>
    <p><?php echo "Buy " .$offer[0][1] ." packs of " .$offer[0][0] ." for PHP " .$offer_price ." (Usual price PHP" .$reg_price .")"?></p>



    <?php include "includes/footer.php"?>
</body>
</html>