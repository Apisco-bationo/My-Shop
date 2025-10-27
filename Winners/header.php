<?php
 session_start();
?>

<div class="main-navbar shadow-sm sticky-top">
    <div class="top-navbar">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-2 d-none d-md-block">
                    <h5 class="brand-name">WINERS SHOP</h5>
                </div>
                <div class="col-md-5 col-12 mb-2 mb-md-0">
                    <form role="search">
                        <div class="input-group">
                            <input type="search" placeholder="Recherchez votre produit" class="form-control" />
                            <button class="btn btn-light" type="submit">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
                <div class="col-md-5 text-end">
                    <ul class="nav justify-content-end">
                        <li class="nav-item">
                            <a class="nav-link" href="cart.php"><i class="fa fa-shopping-cart"></i> Panier (0)</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="fa fa-heart"></i> Liste de souhaits (0)</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fa fa-user"></i>
                                <?php
                                    $_SESSION['username'] = $_GET['username'];
                                    $user = $_SESSION['username'];
                                    echo $user;
                                ?> 
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="profile.php"><i class="fa fa-user"></i> Profil</a></li>
                                <li><a class="dropdown-item" href="checkout.php"><i class="fa fa-list"></i> Commandes</a></li>
                                <li><a class="dropdown-item" href="souhait.php"><i class="fa fa-heart"></i> Souhaits</a></li>
                                <li><a class="dropdown-item" href="cart.php"><i class="fa fa-shopping-cart"></i> Panier</a></li>
                                <li><a class="dropdown-item" href="parametre.php"><i class="fa fa-cog"></i> Paramètres</a></li>
                                <li><a class="dropdown-item" href="aide.php"><i class="fa fa-question-circle"></i> Aide</a></li>
                               <li><a class="dropdown-item" href="login-admin.php"><i class="fa fa-sign-out"></i> Admin</a></li>
                                <li><a class="dropdown-item" href="inscription/deconnexion.php"><i class="fa fa-sign-out"></i> Déconnexion</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand d-md-none" href="#">WINERS SHOP</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-center text-center" id="navbarSupportedContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="index.php">Maison</a></li>
                    <li class="nav-item"><a class="nav-link" href="shop.php">Toutes les catégories</a></li>
                    <li class="nav-item"><a class="nav-link" href="">Nouveautés</a></li>
                    <li class="nav-item"><a class="nav-link" href="ourProducts.php">Nos produits</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Électronique</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Modes</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Accessoires</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Appareils électroménagers</a></li>
                </ul>
            </div>
        </div>
</div>
</nav>
</div>