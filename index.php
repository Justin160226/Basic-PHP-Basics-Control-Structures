<?php
$username = "Justin Ballan";
$greetings = "Welcome to the Candy Store" . $username;
$offer = array(
    "Widget Pack",
    5,
    10,
    8,
);

$usual_price = $offer[1] * [2];
$offer_price = $offer[1] * [3];
$saving = $usual_price - $offer_price;
?>

<!DOCTYPE html>
<hmtl lang = "en">
    <head>
        <meta charset="UTF-8">
        <title>Product</title>
        <style>
            .saving-circle {
                position: fixed;
                top: 10px;
                right: 10px;
                width: 100px;
                height: 100px;
                border-radius: 50%;
                background-color: #ff0000;
                color: white;
                display: flex;
                align-items: center;
                justify-content: center;
                font size: 14px;
                font weight: bold;
            }
        </style>
    </head>
<body>
<h1><?php echo $greetings; ?></h1>
<div class="saving circle">
    Save $<?php echo saving; ?>
</div>
<p>Buy<?php echo $offer[1];?>packs of<?php echo $offers[0];?>and get a discount</p>
<p>Discounted Price: $<?php echo $offer_price; ?></p>
<p>Usual Price: <?php echo $usual_price; ?></p>
</body>
</html>
