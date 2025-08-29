<?php
include "conn.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Records</title>
</head>
<body>
<style>
.opt{
    text-align: right;
    padding-right: 50px;
   
}

</style>

<div class="opt">
<a href="index.php">Add Profile</a>
<a href="records.php">View Records</a>
</div>
<center>
<h1>List of Records</h1>

    <table border="2px solid">
        <tr>
            <th>Id</th>
            <th>Email</th>
            <th>Pass</th>
            <th>Action1</th>
            <th>Action2</th>
        </tr>

        <?php

            $records = mysqli_query($conn, "SELECT * FROM profile");
            while($get_records = mysqli_fetch_array($records)){
        ?>
            <tr>
                <td><?php echo $get_records['id'];?></td>
                <td><?php echo $get_records['email'];?></td>
                <td><?php echo $get_records['password'];?></td>
                <td><a href="delete.php?myid=<?php echo$get_records['id'];?>">DELETE</a></td>
                <td><a href="update.php?myid=<?php echo$get_records['id'];?>">UPDATE</a></td>
            </tr>
        <?php
            }
        ?>
    </table>
</center>

    
</body>
</html>