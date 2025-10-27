<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
</head>
<body>
        <!-- USERS -->
<?php
    require "../connect/connect-2.php";
    $sql = 'SELECT * FROM admin';
    $req = $connect->prepare($sql);
    $req->execute();
    $data = $req->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Welcome</h1>
<table>
    <tr>
        <th>Id</t>
        <th>Username</th>
        <th>email</th>
        <th>name</th>
        <th>code</th>

    </tr>
    <!-- -->
    <?php foreach ($data as $liste) {
    echo "<tr>";
        echo"<td>{$liste['id']}";
        echo"<td>{$liste['username']}</td>";
        echo"<td>{$liste['email']}</td>";
        echo"<td>{$liste['name']}</td>";
        echo"<td>{$liste['code']}</td>";
        echo"<td><a href='./delete-admin.php?id={$liste['id']}'><button>Delete</button></a></td>";
        echo"<td><a href='./modify-admin.php?id={$liste['id']}'><button>Modify</button></a></td>";
    echo"</tr>";
    } ?>
</table>
<button><a href="./add-admin.php">Add admin</a></button>
</body>
</html>