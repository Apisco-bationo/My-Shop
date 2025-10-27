<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users</title>
</head>
<body>
        <!-- USERS -->
<?php
    require "../connect/connect-2.php";
    $sql = 'SELECT * FROM users';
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
    </tr>
    <!-- -->
    <?php foreach ($data as $liste) {
    echo "<tr>";
        echo"<td>{$liste['id']}";
        echo"<td>{$liste['username']}</td>";
        echo"<td>{$liste['email']}</td>";
        echo"<td>{$liste['name']}</td>";
        echo"<td><a href='delete.php?id=<td>{$liste['id']}'><button>Delete</button></a></td>";
        echo"<td><a href='modify.php?id=<td>{$liste['id']}'><button>Modify</button></a></td>";
    echo"</tr>";
    } ?>
</table>
<button><a href="../admin-view.php">back</a></button>
</body>
</html>