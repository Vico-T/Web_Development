<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>swordsswap</title>
    <link rel="stylesheet" href="style.css">

</head>

<div class="menubalk">
        <h1 class="logo"><a href="index.php">SWORD SWAP</a></h1>
        <div class="right">
            <div class="dropdown">
                <button class="btnpuls">Menu</button>
                <div class="dropdown-content">
                    <a href="index.php">Home</a>
                    <a href="azie.php">Azië</a>
                    <a href="europa.php">Europa</a>
                    <!-- <a href="cart.php">cart</a> -->
                    <a href="service.php">Terms and Service</a>
                </div>
            </div>
            <a href="checkout.php">
                <img src="images/shopping-cart.webp" width="30" height="30"></a>
        </div>
</div>

<?php
include ('includes/db.php');
?>