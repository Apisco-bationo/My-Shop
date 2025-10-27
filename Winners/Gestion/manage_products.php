<?php
    
    require "connect-2.php";
    
    function create() {
    
    global $connect;

    if(isset($_POST['newProduct'])){
  
    $name = htmlspecialchars($_POST['name']);
    $price = htmlspecialchars($_POST['price']);
    $category_id = htmlspecialchars($_POST['category_id']);
  
    if(!empty($_POST['name']) AND !empty($_POST['price']) AND !empty($_POST['category_id']))
	{

    $insertdata = $connect->prepare("INSERT INTO products(name, price, category_id) VALUES(?, ?, ?)");

    $insertdata->execute(array($name,  $price, $category_id));

    if($insertdata) { 
  	 header("Location: product-view.php?message=added_success");
      }else{
        echo "Veuillez remplir tous les Champs !";
           }
    }
   }
 }
   create ();

   
   function read() {

   	global $connect;
    
    $readdata = $connect->prepare("SELECT * FROM products ORDER BY id DESC");
    $readdata->execute(array());
    while ($row = $readdata->fetch()) {

    $id = $row['id'];
    $name = $row['name'];
    $price = $row['price'];
    $category_id = $row['category_id'];

    echo "<tr>";
    echo "<td>{$id}</td>";
    echo "<td>{$name}</td>";
    echo "<td>{$price}</td>";
    echo "<td>{$category_id}</td>";
    echo "<td><a href='updateProducts.php?edit={$id}'><i class='fas fa-edit btnedit'></i></a></td>";
    echo "<td><a href='product-view.php?delete={$id}'><font color='white'><i class='fas fa-trash-alt'></i></font></a></td>";
    echo "</tr>";       
      
      }
   } 

    function deleteData() {
    
    global $connect;

    if(isset($_GET['delete'])) {
    $d_id = $_GET['delete'];
    $deletedata = $connect->prepare("DELETE  FROM products WHERE id=$d_id");
    $deletedata->execute(array());

    if($deletedata) {
        header("Location: product-view.php?message=delete_success");
      }
    }
  }
  deleteData();
?>