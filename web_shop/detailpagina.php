    <?php
        include('includes/header.php');
        $id = $_GET['id'];
        $stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
        $stmt->execute([$id]);
        $product_detail = $stmt->fetch();
        if($product_detail !== false){
    ?>
<br>
<!-- laat alles zien -->
    <img src="images/<?php echo $product_detail['afbeelding'];?>" class="image">
    <h4><?php echo $product_detail['naam']; ?></h4>
    <?php if($product_detail['sale'] > "0.00")
        { ?>
        <!-- sale prijs -->
        <p class="sale">SALE</p>
        <p class="price"><s>&euro;<?php echo $product_detail['prijs']; ?></s></p>
        <p>&euro;<?php echo $product_detail['sale']; ?></p>
    <?php 
        }else{?>
        <!-- normale prijs -->
        <p>&euro;<?php echo $product_detail['prijs']; ?></p>
    <?php 
        }?>
    <p><?php echo $product_detail['omschrijving']; ?><p>
<br>
<!-- form voor hoeveel producten -->
<form action="checkout.php">
     <input type="hidden" name="product_id" value="<?php echo $product_detail['id'];?>">
       <div class="optie">
      <label for="aantal">Amount</label>
      <select id="aantal" name="aantal">
         <option value="1">1</option>
         <option value="2">2</option>
         <option value="3">3</option>
         <option value="4">4</option>
         <option value="5">5</option>
      </select>
   </div>
   <input type="submit" value="Place Order" class="knop">
</form>
    <?php
        }else{
        echo "no products found";
        }
    ?>
   <br>
   <!-- buttons voor naar home page -->
<a href="javascript:history.back();"><button class="btnpuls">&larr  ; Home</button></a>
<?php
    include('includes/footer.php');
?>