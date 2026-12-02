<?php
    include('includes/header.php');

//gegevens uit vormulier
    $voornaam = htmlspecialchars($_POST['voornaam']);
    $aantal = $_POST['aantal'];

//juiste product uit database
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
    $stmt->execute([$id]);
    $product_detail = $stmt->fetch();
?>

<p>Thank You <?php echo $voornaam?>!</p>
<p>For ordering <strong><?php echo $aantal?> <?php echo $product_detail['naam']?></strong>!</p>
<p>Your order is recieved and being processed.</p>

<button><a href="index.php">Home</a></button>

<?php
include('includes/footer.php');
?>