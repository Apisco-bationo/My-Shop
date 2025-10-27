<?php
    require "manage_products.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Ton CSS personnalisé -->
  <link rel="stylesheet" href="./css/style.css" />
     <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css"> 

 <!-- Police -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.8/css/all.css">

    <title>Products-view</title>
</head>
<body>
	<div class = "container-fluid">  
<h2 class = "title" > Welcome to products view : </h2>
<div class="alert alert-secondary" role="alert">
<button type="button" class="btn btn-primary"><a href="products-view.php">products</a></button> 
<button type="button" class="btn btn-success"><a href="../admin/users.php">users</a></button>
<button type="button" class="btn btn-primary"><a href="./admin-view.php">admin</a></button>
<button type="button" class="btn btn-primary"><a href="categories-view.php">categories</a></button>
</div>
  <h3 class = "title"> <i class="fas fa-swatchbook"></i> ADD PRODUCT <i class="fas fa-database"></i></h3>
		</br>

		<div class="d-flex justify-content-center">
		<form action="" method="POST" class="w-50">
        <div>
        <input type="text" name="name" class="form-control" placeholder="PRODUCT NAME" >
        </div>
        <div>
        <input type="text" class="form-control" name="price" placeholder="PRICE">
        </div>
        <div>
        <input type="int" name="category_id" class="form-control" placeholder="CATEGORY_ID" >
        </div>
        <div class="d-flex justify-content-center">
          <button type="submit" class="btn btn-secondary" id="btn-update" name="newProduct">ADD PRODUCT</button>
        </div>
	    </form>
		</div>
</br>
<div class="d-flex table-data justify-content-center">
        <table id="th" class="table table-striped table-dark">
        <thead>
        <tr>
        <th>ID</th>
        <th>PRODUCT_NAME</th>
        <th>PRICE</th>
        <th>CATEGORY_ID</th>
        <th>Edit</th>
        <th>Delete</th>
        </tr>  
        </thead>
        <tbody>
            <?php

            read();
            
            ?>
            
        </tbody>
        </table>
        </div>
  </div>
</div>
</body>
</html>