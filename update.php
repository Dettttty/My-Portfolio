<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Records</title>
</head>
<body>
    
<a href="records.php">Back to Records</a>
    
<?php

include "conn.php";
$id = $_GET['myid'];

$get_data = mysqli_query($conn,"SELECT * FROM profile WHERE id='$id'");

while($row= mysqli_fetch_object($get_data)){
    $email= $row -> email;
    $pass= $row -> password;

}

?>
<center>
<h1>Update Profile</h1>
<form action=process.php?id=<?php echo $id;?> method ="POST">
   
    <label>Email</label></br>
    <input type = "email" name="email" required value="<?php echo $email;?>"></p>

    <label>Password</label></br>
    <input type = "text" name="pass" required value="<?php echo $pass;?>"></p>

    <input type = "submit" name="update_profile" value="UPDATE">
</form>
</center>

</body>
</html>