<!-- <?php
// session_start();
// include('includes/header.php');

//gegevens uit vormulier
// $voornaam = htmlspecialchars($_POST['voornaam']);
// $aantal = $_POST['aantal'];
// if(isset($_POST['cart'])){
    // if(isset($_SESSION['cartcontent'])){
        // ?>
    <?php
        // array_push($_SESSION['cartcontent'],$_POST['product_id']);
        // }else{
            // $_SESSION['cartcontent'] = [];
            // array_push($_SESSION['cartcontent'],$_POST['product_id']);
            // }
            // }
            // $stmt = $pdo->prepare("SELECT * FROM producten WHERE id IN (".implode(",",$_SESSION['cartcontent']).")");
            // $stmt->execute();
            // $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            // $aantal = count($_SESSION['cartcontent']);
            // foreach($rows as $row){
                // $prijs = $row['prijs'] * $aantal;
                // ?>

<h3>Thank You <?php echo $voornaam?>!</h3>
<h3>For ordering <strong><?php echo $aantal?> <?php echo $row['naam']?></strong>!</h3>
<h3>Your total price is: &euro;<?php echo $prijs?>.</h3>
<h3>Your order is recieved and being processed.</h3>
<?php
// }
// ?>
<button><a href="index.php">Home</a></button>

<?php
// session_destroy();
// include('includes/footer.php');
// ?> -->

<?php 
      include('includes/header.php');
      if(isset($_POST['product_id'])){
        $id = $_POST['product_id'];
        $stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
        $stmt->execute([$id]);
        $product_detail = $stmt->fetch();
        $voornaam = htmlspecialchars($_POST['voornaam']);
        $aantal = $_POST[$aantal];
        $prijs = $product_detail['prijs'] * $aantal;
    //   }
?>

<h3>Thank you <?php echo $voornaam?>!</h3>
<h3>Your order of <?php echo $aantal?> <?php echo $product_detail['naam']?> is recieved and being processed</h3>
<h3>Your total will be &euro;<?php $prijs?>.</h3>


<?php
      }
      ?>