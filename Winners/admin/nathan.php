<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin</title>
    </head>
    <body>
        <?php
            require "../connect/connect.php";
            $sql = "SELECT * FROM admin";
            $req = $connect->prepare($sql);
            $req->execute();
            $data = $req->fetchAll(PDO::FETCH_ASSOC);
        ?>
        <table>
            <?php foreach ($data as $liste) {?>
                <tr>
                    <td><?php echo $liste['id'];?></td>
                    <td><?php echo $liste['username'];?></td>
                    <td><?php echo $liste['email'];?></td>
                    <td><?php echo $liste['name'];?></td>
                    <td><?php echo $liste['code'];?></td>
                    <td><a href="<?php echo "./delete-admin.php?id=".$liste['id']; ?>"><button>Delete</button></a></td>
                    <td><a href="<?php echo "./modify-admin.php?id=".$liste['id']; ?>"><button>Modify</button></a></td>
                </tr>
            <?php }?>
        </table>
    </body>
</html>