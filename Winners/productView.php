<?php
require_once 'connect-2.php'; // fichier qui contient la connexion PDO $pdo

$id = $_GET['id'] ?? 1; // ID produit par défaut

// // Récupération du produit
// $stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
// $stmt->execute([$id]);
// $produit = $stmt->fetch(PDO::FETCH_ASSOC);                  
// if (!$produit) {
//     die("Produit non trouvé");
// }

?>


?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Team WINERS</title>
  <link rel="stylesheet" href="style.css">
  <script src="script.js"></script>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css"> 

 <!-- Police -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.8/css/all.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/tiny-slider.css">
    <link rel="stylesheet" href="css/style.css">

</head>
<body>
  <!-- Navigation place -->
  <?php include 'header.php' ?>
  <!-- End Navigation place -->

  <!-- Products Viewing -->

    <div class="py-3 py-md-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-5 mt-3">
                    <div class="bg-white border">
                        <img src="hp-laptop.jpg" class="w-100" alt="Img">
                    </div>
                </div>
                <div class="col-md-7 mt-3">
                    <div class="product-view">
                        <h4 class="product-name">
                            HP Laptop 15IQasd54
                            <label class="label-stock bg-success">In Stock</label>
                        </h4>
                        <hr>
                        <p class="product-path">
                            Home / Category / Product / HP Laptop
                        </p>
                        <div>
                            <span class="selling-price">$399</span>
                            <span class="original-price">$499</span>
                        </div>
                        <div class="mt-2">
                            <div class="input-group">
                                <span class="btn btn1"><i class="fa fa-minus"></i></span>
                                <input type="text" value="1" class="input-quantity" />
                                <span class="btn btn1"><i class="fa fa-plus"></i></span>
                            </div>
                        </div>
                        <div class="mt-2">
                            <a href="" class="btn btn1"> <i class="fa fa-shopping-cart"></i> Add To Cart</a>
                            <a href="" class="btn btn1"> <i class="fa fa-heart"></i> Add To Wishlist </a>
                        </div>
                        <div class="mt-3">
                            <h5 class="mb-0">Small Description</h5>
                            <p>
                                Winers Shop, votre boutique de confiance pour des produits modernes, accessibles et de qualité, pensés pour répondre à tous vos besoins du quotidien.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 mt-3">
                    <div class="card">
                        <div class="card-header bg-white">
                            <h4>Description</h4>
                        </div>
                        <div class="card-body">
                            <p>
                               Depuis sa création, Winers Shop s'engage à offrir à sa clientèle une sélection de produits utiles, innovants et esthétiques. Grâce à une expérience d’achat simple, rapide et sécurisée, nous vous accompagnons dans vos choix avec des articles soigneusement choisis, que ce soit pour la maison, la mode, les accessoires ou les cadeaux personnalisés. Notre mission : vous simplifier la vie tout en vous garantissant un excellent rapport qualité-prix.


                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
   <!-- End of Products Viewing -->

   <!-- Footer place -->
    <?php include 'footer.php' ?>
   <!-- End Footer place -->
    
    <!-- JS Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</body>
</html>
