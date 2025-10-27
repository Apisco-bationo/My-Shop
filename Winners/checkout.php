<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Commande - Winers Shop</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
	<?php include 'header.php'; ?>
    <div class="untree_co-section">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-10 mb-5">
            <h2 class="h3 mb-3 text-black">Commande</h2>
            <div class="p-3 p-lg-5 border bg-white">

              <div class="form-check mb-3">
                <input type="checkbox" class="form-check-input" id="client-retour">
                <label class="form-check-label" for="client-retour">Déjà client ? Cliquez ici pour vous connecter</label>
              </div>

              <h3 class="mb-4">Détails de facturation</h3>
              <form>
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label for="pays" class="form-label">Pays</label>
                    <select class="form-control" id="pays">
                      <option value="">Sélectionnez un pays</option>
                      <option value="fr">France</option>
                      <option value="ci">Côte d'Ivoire</option>
                      <option value="be">Belgique</option>
                      <option value="ca">Canada</option>
                      <option value="de">Allemagne</option>
                      <option value="us">États-Unis</option>
                    </select>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="prenom" class="form-label">Prénom</label>
                    <input type="text" class="form-control" id="prenom" placeholder="Votre prénom">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" class="form-control" id="nom" placeholder="Votre nom">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="societe" class="form-label">Nom de la société (facultatif)</label>
                    <input type="text" class="form-control" id="societe">
                  </div>
                  <div class="col-md-12 mb-3">
                    <label for="adresse" class="form-label">Adresse</label>
                    <input type="text" class="form-control" id="adresse" placeholder="Rue et numéro">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="ville" class="form-label">Ville</label>
                    <input type="text" class="form-control" id="ville">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="code-postal" class="form-label">Code Postal</label>
                    <input type="text" class="form-control" id="code-postal">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="telephone" class="form-label">Téléphone</label>
                    <input type="text" class="form-control" id="telephone" placeholder="Votre numéro">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Adresse Email</label>
                    <input type="email" class="form-control" id="email">
                  </div>
                  <div class="col-md-12 mb-3">
                    <label class="form-label">Notes de commande</label>
                    <textarea class="form-control" rows="5" placeholder="Notes à propos de votre commande, ex. livraison..." id="notes"></textarea>
                  </div>
                </div>
              </form>

              <div class="row mt-5">
                <div class="col-md-12">
                  <h3 class="mb-3">Votre commande</h3>
                  <div class="border p-4 mb-4">
                    <p class="mb-0">Produit : <strong>Nom du produit</strong></p>
                    <p class="mb-0">Total : <strong>25.000 fcfa</strong></p>
                  </div>

                  <div class="border p-4 mb-4">
                    <h4 class="mb-3">Méthodes de paiement</h4>
                    <div class="form-check">
                      <input type="radio" class="form-check-input" name="paiement" id="virement" checked>
                      <label class="form-check-label" for="virement">Virement bancaire</label>
                    </div>
                    <div class="form-check">
                      <input type="radio" class="form-check-input" name="paiement" id="cheque">
                      <label class="form-check-label" for="cheque">Chèque</label>
                    </div>
                    <div class="form-check">
                      <input type="radio" class="form-check-input" name="paiement" id="paypal">
                      <label class="form-check-label" for="paypal">PayPal</label>
                    </div>
                    <button type="submit" class="btn btn-success mt-4">Passer la commande</button>
                  </div>

                </div>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
	<!-- Start Footer Section -->
	<?php include 'footer.php'; ?>
	<!-- End Footer Section -->

	<script src="js/bootstrap.bundle.min.js"></script>
	<script src="js/custom.js"></script>
  </body>
</html>
