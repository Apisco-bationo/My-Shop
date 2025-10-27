<?php

require "manage_products.php";

if(isset($_GET['edit'])) {
    $e_id = $_GET['edit'];
    $editdata = $connect->prepare("SELECT * FROM products WHERE id=$e_id");
    $editdata->execute(array());
    $row = $editdata->fetch();

    $id = $row['id'];
    $name = $row['name'];
    $price = $row['price'];
    $category_id = $row['category_id'];
 }else{
    header("Location: product-view.php");
 }

    
    if(isset($_POST['updateProduct'])) {

    $e_name = $_POST['name'];
    $e_price = $_POST['price'];
    $e_category_id = $_POST['category_id'];
  
if(!empty($_POST['name']) AND !empty($_POST['price']) AND !empty($_POST['category_id']))
    {

    $updatedata = $connect->prepare("UPDATE products SET name='$e_name', price='$e_price', category_id='$e_category_id' WHERE id=$e_id");

    $updatedata->execute(array());

    if($updatedata) { 
     header("Location: product-view.php?message=updated_success");
      }
    }  
  }
?>

<!DOCTYPE html>
<html lang="fr-CI" xml:lang="fr-CI">
<head>
     <meta charset="UTF-8"/>
     <meta http-equiv="X-UA-Compatible" content="IE=edge">
     <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	 <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
	 <meta name="description" content="">
	 <meta name="author" content="">
	 
     
</head>
<body >
          <h1> <i class="fas fa-swatchbook"></i> UPDATE PRODUCT <i class="fas fa-database"></i></h1>
		</br>

		<div class="d-flex justify-content-center">
		<form action="" method="POST" class="w-50">
		<div>
        <input type="text" autocomplete="off" class="form-control" name="id" placeholder="ID" value="<?php echo $id; ?>">
        </div>
        <div>
        <input type="text" name="name" class="form-control" placeholder="PRODUCT NAME" value="<?php echo $name; ?>">
        </div>
        <div>
        <input type="text" class="form-control" name="price" placeholder="PRICE" value="<?php echo $price; ?>">
        </div>
        <div>
        <input type="int" name="category_id" class="form-control" placeholder="CATEGORY_ID" value="<?php echo $category_id; ?>">
        </div>
        <div class="d-flex justify-content-center">
          <button type="submit" class="btn btn-secondary" id="btn-update" name="updateProduct">UPDATE PRODUCT</button>
          <button class="btn btn-danger"><a href="product-view.php">CANCEL</a></button>
        </div>
	    </form>
		</div>

</body>
</html>