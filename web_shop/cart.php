<!-- <?php
// session_start();
// include('includes/header.php');

// if(isset($_POST['cart'])){
    // if(isset($_SESSION['cartcontent'])){
        // ?>
    <!-- <?php -->
        // array_push($_SESSION['cartcontent'],$_POST['product_id']);
    // }else{
        // $_SESSION['cartcontent'] = [];
        // array_push($_SESSION['cartcontent'],$_POST['product_id']);
        // }
        // }
        // $stmt = $pdo->prepare("SELECT * FROM producten WHERE id IN (".implode(",",$_SESSION['cartcontent']).")");
// $stmt->execute();
// $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
// $prijs = $rows[0]['prijs'] * $aantal;
// foreach($rows as $row){
    // $aantal = $_GET['aantal'];
// ?>
  <img src="images/<?php echo $row['afbeelding'];?>">
    <h4><?php echo $aantal?> <?php echo $row['naam']; ?></h4>
    <h4>&euro;<?php echo $row['prijs'];?></h4>
    <?php } ?>
    <form action="checkout.php">
         <input type="submit" value="Place Order" class="knop">
    </form> -->