<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
</head>
<body>
<style>
.opt{
    text-align: right;
    padding-right: 50px;
   
}
</style>

<div class="opt">
<a href="index.php">Add Profile</a> |
<a href="records.php">View Records</a>
</div>

<center>
    <h1>User Profile</h1>
    <form action="process.php" method="POST">

        <label>Email</label></br>
        <input type="email" name="email" required></p>

        <label>Password</label></br>
        <input type="password" name="pass" required></p>

        <input type="submit" name="user_profile" value="REGISTER"></p>
    </form>
</center>
    
</body>
</html>