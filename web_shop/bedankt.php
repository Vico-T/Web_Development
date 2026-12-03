<?php 
      include('includes/header.php');
      if(isset($_POST['product_id'])){
        $id = $_POST['product_id'];
        $stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
        $stmt->execute([$id]);
        $product_detail = $stmt->fetch();
        $voornaam = htmlspecialchars($_POST['voornaam']);
        $aantal = $_POST['aantal'];
        $prijs = $product_detail['prijs'] * $aantal;
        }
?>


<h3>Thank you <?php echo $voornaam?>!</h3>
<h3>Your order of <strong><?php echo $aantal?> <?php echo $product_detail['naam']?></strong> is recieved and being processed</h3>
<h3>Your total is: &euro;<?php echo $prijs?>.</h3>

<a href="index.php"><button class="btnpuls">&larr; Home</button></a>
<?php
    include('includes/footer.php');
?>