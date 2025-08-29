<?php
include "conn.php";

$id= $_GET['myid'];

$delete = mysqli_query($conn, "DELETE FROM profile WHERE id='$id'");

    if($delete ==true){
?>
    <script>
        alert("Data is Deleted!");
        window.location.href="records.php";
    </script>
    
    <?php
    }else{
    ?>
    
    <script>
        alert("Data is not Deleted!");
        window.location.href="records.php";
    </script>
    <?php
    }
?>