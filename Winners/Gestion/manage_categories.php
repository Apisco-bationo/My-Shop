<?php
    
    require "connect-2.php";
    
    function create() {
    
    global $connect;

    if(isset($_POST['newCategory'])){
  
    $name = htmlspecialchars($_POST['name']);
    $type = htmlspecialchars($_POST['type']);
    $parent_id = htmlspecialchars($_POST['parent_id']);
  
    if(!empty($_POST['name']) AND !empty($_POST['type']) AND !empty($_POST['parent_id']))
	{

    $insertdata = $connect->prepare("INSERT INTO categories(name, type, parent_id) VALUES(?, ?, ?)");

    $insertdata->execute(array($name,  $type, $parent_id));

    if($insertdata) { 
  	 header("Location: categories-view.php?message=added_success");
      }else{
        echo "Veuillez remplir tous les Champs !";
           }
    }
   }
 }
   create ();

   
   function read() {

   	global $connect;
    
    $readdata = $connect->prepare("SELECT * FROM categories ORDER BY id DESC");
    $readdata->execute(array());
    while ($row = $readdata->fetch()) {

    $id = $row['id'];
    $name = $row['name'];
    $type = $row['type'];
    $parent_id = $row['parent_id'];

    echo "<tr>";
    echo "<td>{$id}</td>";
    echo "<td>{$name}</td>";
    echo "<td>{$type}</td>";
    echo "<td>{$parent_id}</td>";
    echo "<td><a href='updateCategories.php?edit={$id}'><i class='fas fa-edit btnedit'></i></a></td>";
    echo "<td><a href='categories-view.php?delete={$id}'><font color='white'><i class='fas fa-trash-alt'></i></font></a></td>";
    echo "</tr>";       
      
      }
   } 

    function deleteData() {
    
    global $connect;

    if(isset($_GET['delete'])) {
    $d_id = $_GET['delete'];
    $deletedata = $connect->prepare("DELETE  FROM categories WHERE id=$d_id");
    $deletedata->execute(array());

    if($deletedata) {
        header("Location: categories-view.php?message=delete_success");
      }
    }
  }
  deleteData();
?>