<?php

include "conn.php";

if(isset($_POST['user_profile'])){

    $email = $_POST['email'];
    $pass = $_POST['pass'];
    
    $val= mysqli_query($conn, "SELECT * FROM profile WHERE email='$email'");
    $num_email = mysqli_num_rows($val);

    if($num_email <=0){
        $insert = mysqli_query($conn, "INSERT INTO profile VALUES('0','$email','$pass')");

            if($insert ==true){
                ?>
            <script>
                alert("Data is Inserted Successfully!");
                window.location.href="records.php";
            </script>

 
            <?php
            }else{
            ?>
            <script>
                alert("Email is already in use");
                window.location.href="index.php";
            </script>
            <?php

            }
    }
}

    if(isset($_POST['update_profile'])){

        $id = $_GET ['id'];
        $email = $_POST ['email'];
        $pass = $_POST ['pass'];

    $update = mysqli_query($conn, "UPDATE profile set email='$email', password='$pass' WHERE id='$id'");

        if($update == true){
            ?>
            <script>
            alert("Data is updated!");
            window.location.href="records.php";
            </script>
        
        <?php
        }else{
        ?>   

            <script>
            alert ("No Data is updated!");
            window.location.href="records.php";
            </script>
        <?php
        }
    }
?>