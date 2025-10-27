<?php
session_start();

// Exemple de panier stocké dans la session
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [
        [
            'id' => 1,
            'nom' => 'Produit 1',
            'prix' => 49000,
            'quantite' => 1,
            'image' => 'images/204d349f4ee10da179bf9718483f7cee.jpg'
        ],
        [
            'id' => 2,
            'nom' => 'Produit 2',
            'prix' => 49000,
            'quantite' => 1,
            'image' => 'images/536c3b278d5c60184be38f285f51b295.jpg'
        ]
    ];
}

// Mise à jour des quantités si formulaire envoyé
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quantite'])) {
    foreach ($_POST['quantite'] as $index => $qte) {
        $_SESSION['panier'][$index]['quantite'] = max(1, (int)$qte);
    }
}

// Calcul total
$total = 0;
foreach ($_SESSION['panier'] as $produit) {
    $total += $produit['prix'] * $produit['quantite'];
}
?>


<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="author" content="Untree.co">
  <link rel="shortcut icon" href="favicon.png">

  <meta name="description" content="" />
  <meta name="keywords" content="bootstrap, bootstrap4" />

  <!-- Bootstrap CSS -->
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <link href="css/tiny-slider.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title>Winers Shop</title>
</head>

<body>

<?php include 'header.php'; ?>

<!-- Start Hero Section -->
<div class="hero">
  <div class="container">
    <div class="row justify-content-between">
      <div class="col-lg-5">
        <div class="intro-excerpt">
          <h1>Panier</h1>
        </div>
      </div>
      <div class="col-lg-7">
        <img src="images/main.jpg" alt="Image" class="imf-fluid">
      </div>
    </div>
  </div>
</div>
<!-- End Hero Section -->

<div class="untree_co-section before-footer-section">
  <div class="container">
    <div class="row mb-5">
      <form class="col-md-12" method="post">
        <div class="site-blocks-table">
          <table class="table">
            <thead>
              <tr>
                <th class="product-thumbnail">Image</th>
                <th class="product-name">Produit</th>
                <th class="product-price">Prix</th>
                <th class="product-quantity">Quantité</th>
                <th class="product-total">Total</th>
                <th class="product-remove">Supprimer</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="product-thumbnail">
                  <img src="images/204d349f4ee10da179bf9718483f7cee.jpg" alt="Image" class="img-fluid">
                </td>
                <td class="product-name">
                  <h2 class="h5 text-black">Produit 1</h2>
                </td>
                <td>49 000 FCFA</td>
                <td>
                  <div class="input-group mb-3 d-flex align-items-center quantity-container" style="max-width: 120px;">
                    <div class="input-group-prepend">
                      <button class="btn btn-outline-black decrease" type="button">&minus;</button>
                    </div>
                    <input type="text" class="form-control text-center quantity-amount" value="1" placeholder="" aria-label="Quantité" aria-describedby="button-addon1">
                    <div class="input-group-append">
                      <button class="btn btn-outline-black increase" type="button">&plus;</button>
                    </div>
                  </div>
                </td>
                <td>49 000 FCFA</td>
                <td><a href="#" class="btn btn-black btn-sm">X</a></td>
              </tr>

              <tr>
                <td class="product-thumbnail">
                  <img src="images/536c3b278d5c60184be38f285f51b295.jpg" alt="Image" class="img-fluid">
                </td>
                <td class="product-name">
                  <h2 class="h5 text-black">Produit 2</h2>
                </td>
                <td>49 000 FCFA</td>
                <td>
                  <div class="input-group mb-3 d-flex align-items-center quantity-container" style="max-width: 120px;">
                    <div class="input-group-prepend">
                      <button class="btn btn-outline-black decrease" type="button">&minus;</button>
                    </div>
                    <input type="text" class="form-control text-center quantity-amount" value="1" placeholder="" aria-label="Quantité" aria-describedby="button-addon1">
                    <div class="input-group-append">
                      <button class="btn btn-outline-black increase" type="button">&plus;</button>
                    </div>
                  </div>
                </td>
                <td>49 000 FCFA</td>
                <td><a href="#" class="btn btn-black btn-sm">X</a></td>
              </tr>
            </tbody>
          </table>
        </div>
      </form>
    </div>

    <div class="row">
      <div class="col-md-6">
        <div class="row mb-5">
          <div class="col-md-6 mb-3 mb-md-0">
            <button class="btn btn-black btn-sm btn-block">Mettre à jour le panier</button>
          </div>
          <div class="col-md-6">
            <button class="btn btn-outline-black btn-sm btn-block">Continuer vos achats</button>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <label class="text-black h4" for="coupon">Coupon</label>
            <p>Entrez votre code promo si vous en avez un.</p>
          </div>
          <div class="col-md-8 mb-3 mb-md-0">
            <input type="text" class="form-control py-3" id="coupon" placeholder="Code promo">
          </div>
          <div class="col-md-4">
            <button class="btn btn-black">Appliquer le coupon</button>
          </div>
        </div>
      </div>
      <div class="col-md-6 pl-5">
        <div class="row justify-content-end">
          <div class="col-md-7">
            <div class="row">
              <div class="col-md-12 text-right border-bottom mb-5">
                <h3 class="text-black h4 text-uppercase">Total du panier</h3>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-md-6">
                <span class="text-black">Sous-total</span>
              </div>
              <div class="col-md-6 text-right">
                <strong class="text-black">230 000 FCFA</strong>
              </div>
            </div>
            <div class="row mb-5">
              <div class="col-md-6">
                <span class="text-black">Total</span>
              </div>
              <div class="col-md-6 text-right">
                <strong class="text-black">230 000 FCFA</strong>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12">
                <button class="btn btn-black btn-lg py-3 btn-block" onclick="window.location='checkout.html'">Passer à la caisse</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

<?php include 'footer.php'; ?>

<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/tiny-slider.js"></script>
<script src="js/custom.js"></script>
</body>

</html>
