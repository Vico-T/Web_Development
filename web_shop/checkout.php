   <?php 
      include('includes/header.php');
      if(isset($_GET['id'])){
      $id = $_GET['id'];
      $stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
      $stmt->execute([$id]);
      $product_detail = $stmt->fetch();
      }
      ?>

   <h1>Check Out</h1>
   <?php if(isset($id)){
   ?>
   <form action="bedankt.php?id=<?php echo $id?> " method="post" class="formulier">
      <input type="hidden" name="product_id" value="<?php echo $product_detail['id'];?>">
      <h2>Ordering: <?php echo $product_detail['naam'];?></h2>
      <h2>Price: &euro; <?php echo $product_detail['prijs'];?></h2>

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