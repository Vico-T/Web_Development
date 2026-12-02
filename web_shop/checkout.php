<?php 
// session_start();
      include('includes/header.php');
      if(isset($_GET['product_id'])){
      $id = $_GET['product_id'];
      $stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
      $stmt->execute([$id]);
      $product_detail = $stmt->fetch();
      $aantal = $_GET['aantal'];
      $prijs = $product_detail['prijs'] * $aantal;
      }
      ?>

   <h1>Check Out</h1>
   <?php
   
//    if(isset($_SESSION['cartcontent'])){

//         $stmt = $pdo->prepare("SELECT * FROM producten WHERE id IN (".implode(",",$_SESSION['cartcontent']).")");
// $stmt->execute();
// $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
// // var_dump($rows);
// // var_dump("SELECT * FROM producten WHERE id IN (".implode(",",$_SESSION['cartcontent']).")");
// $aantal = ;

   
   
   
   // ?>
   <!-- <form action="bedankt.php" method="post" class="formulier">
      <input type="hidden" name="product_id" value="<?php echo $row['id'];?>">
      <input type="hidden" name="aantal" value="<?php echo $aantal?>"> -->

      <!-- <?php
      // foreach($rows as $row){
   // $prijs = $row['prijs'] * $aantal;

// ?>
    <?php  ?>
      <h3>Ordering: <?php echo $aantal?> <?php echo $row['naam'];?></h3>
      <h3>Price: &euro;<?php echo $prijs?></h3>
<?php  ?>
    <div class="gegevens">
      <label for="naam">Fist name</label>
      <input type="text" id="voornaam" name="voornaam" placeholder="Lucas" required>
   </div>

   <div class="gegevens">
      <label for="achternaam">Last name</label>
      <input type="text" id="achternaam" name="achternaam" placeholder="Bonkers" required>
   </div>

   <div class="gegevens">
      <label for="e-mail">E-mail</label>
      <input type="email" id="e-mail" name="e-mail" placeholder="som3thing@gmail.com" required>
   </div>

   <div class="optie">
      <label for="land">Country</label>
      <select id="land" name="land">
         <option value="Netherlands">Netherlands</option>
         <option value="Belgium">Belgium</option>
         <option value="Germany">Germany</option>
         <option value="UK">UK</option>
         <option value="Switzerland">Switzerland</option>
         <option value="Denmark">Denmark</option>
      </select>
   </div>

   <div class="gegevens">
      <label for="stad">City</label>
      <input type="stad" id="stad" name="stad">
   </div>

   <div class="gegevens">
      <label for="straat">Street</label>
      <input type="straat" id="straat" name="straat">
   </div>

   <div class="gegevens">
      <label for="postcode">Postalcode</label>
      <input type="postcode" id="postcode" name="postcode" placeholder="1012 RL" required>
   </div>

   <div class="vinkje">
      <label for="voorwaarden">I agree to the <a href="service.php">terms and services</a></label>
      <input type="checkbox" id="checkbox" name="checkbox" required>
   </div>
   <br>
   <input type="submit" value="Place Order" class="knop" href="bedankt.php">
</form>
<?php
   // } else {?>
   <p>No products selected</p>
   <?php
   // }?>
   <br>
   <br>
   <a href="javascript:history.back();"><button class="btnpuls">&larr; Back</button></a>
   <br>
   <a href="index.php" class="btnpuls"><button>&larr; Home</button></a>
<?php
// include('includes/footer.php');
// ?> -->


<!-- oude werkende code -->
 <?php if(isset($id)){
   ?>
   <form action="bedankt.php" method="post" class="formulier">
      <input type="hidden" name="product_id" value="<?php echo $product_detail['id'];?>">
      <h3>Order: <?php echo $product_detail['naam'];?></h2>
      <h3>Amount: <?php echo $aantal?></h2>
      <h3>Price: &euro;<?php echo $prijs?>

    <div class="gegevens">
      <label for="naam">First name</label>
      <input type="text" id="voornaam" name="voornaam" placeholder="Lucas" required>
   </div>

   <div class="gegevens">
      <label for="achternaam">Last name</label>
      <input type="text" id="achternaam" name="achternaam" placeholder="Bonkers" required>
   </div>

   <div class="gegevens">
      <label for="e-mail">E-mail</label>
      <input type="email" id="e-mail" name="e-mail" placeholder="som3thing@gmail.com" required>
   </div>

   <div class="optie">
      <label for="land">Country</label>
      <select id="land" name="land">
         <option value="Netherlands">Netherlands</option>
         <option value="Belgium">Belgium</option>
         <option value="Germany">Germany</option>
         <option value="UK">UK</option>
         <option value="Switzerland">Switzerland</option>
         <option value="Denmark">Denmark</option>
      </select>
   </div>

   <div class="gegevens">
      <label for="stad">City</label>
      <input type="stad" id="stad" name="stad">
   </div>

   <div class="gegevens">
      <label for="straat">Street</label>
      <input type="straat" id="straat" name="straat">
   </div>

   <div class="gegevens">
      <label for="postcode">Postalcode</label>
      <input type="postcode" id="postcode" name="postcode" placeholder="1012 RL" required>
   </div>

   <div class="vinkje">
      <label for="voorwaarden">I agree to the <a href="service.php">terms and services</a></label>
      <input type="checkbox" id="checkbox" name="checkbox" required>
   </div>
   <br>
   <input type="submit" value="Place Order" class="knop" href="bedankt.php">
</form>
<?php
   } else {?>
   <p>No products selected</p>
   <?php
   }?>
   <br>
   <br>
   <a href="javascript:history.back();"><button class="btnpuls">&larr; Back</button></a>
   <br>
   <a href="index.php" class="btnpuls"><button>&larr; Home</button></a>
<?php
include('includes/footer.php');
?>