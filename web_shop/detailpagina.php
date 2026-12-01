    <?php
        include('includes/header.php');
        $id = $_GET['id'];
        $stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
        $stmt->execute([$id]);
        $product_detail = $stmt->fetch();
        if($product_detail !== false){
    ?>
<br>
    <img src="images/<?php echo $product_detail['afbeelding'];?>">
    <h4><?php echo $product_detail['naam']; ?></h4>
    <?php if($product_detail['sale'] > "0.00")
        { ?>
        <p class="sale">SALE</p>
        <p class="price"><s>&euro;<?php echo $product_detail['prijs']; ?></s></p>
        <p>&euro;<?php echo $product_detail['sale']; ?></p>
    <?php 
        }else{?>
        <p>&euro;<?php echo $product_detail['prijs']; ?></p>
    <?php 
        }?>
    <p><?php echo $product_detail['omschrijving']; ?><p>
    <?php
        }else{
        echo "no products found";
        }
    ?>
<br>
     <a href="checkout.php?id=<?php echo $id;?>"><button class="but">Checkout</button></a> <a href="javascript:history.back();"><button class="btnpuls">&larr; Home</button></a>
<?php
    include('includes/footer.php');
?>