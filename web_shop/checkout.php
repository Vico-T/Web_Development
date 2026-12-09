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
   if(isset($id)){
?>
<!-- form -->
<form action="bedankt.php" method="post" class="formulier">
   <!-- stuurt gegevens op naar bedankt.php -->
   <input type="hidden" name="product_id" value="<?php echo $product_detail['id'];?>">
   <input type="hidden" name="aantal" value="<?php echo $aantal;?>">
   <!-- laat zien hoeveel je van wat hebt besteld en de totaal prijs -->
   <h3>Order: <?php echo $product_detail['naam'];?></h2>
   <h3>Amount: <?php echo $aantal?></h2>
   <h3>Price: &euro;<?php echo $prijs?>
<br>
<br>
    <div class="gegevens">
      <label for="naam">First name</label>
      <input type="text" id="voornaam" name="voornaam" placeholder="Lucas" required>
   </div>

   <div class="gegevens">
      <label for="achternaam">Last name</label>
      <input type="text" id="achternaam" name="achternaam" placeholder="Bonkers" required>
   </div>

   <div class="gegevens">
      <div class="e-mail">
         <label for="e-mail">E-mail</label>
         <input type="email" id="e-mail" name="e-mail" placeholder="som3thing@gmail.com" required>
      </div>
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
   <input type="submit" value="Place Order" class="knop">
</form>
<!-- home buttons -->
<?php
   } else {?>
   <p>No products selected</p>
   <?php
   }?>
   <br>
   <br>
<?php
include('includes/footer.php');
?>