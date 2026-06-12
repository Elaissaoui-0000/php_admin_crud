<?php
include './connect_db.php';

if(isset($_GET['deleteid'])){
    $id = $_GET['deleteid'];
    $sql = "DELETE FROM users WHERE id = $id";
    $res = mysqli_query($con, $sql);
    if($res){
        header('location: index.php');
    }else{
        echo "<script>alert('USER IS NOT DELETE');</script>";
        echo "Error: ". mysqli_error($con);
    }
}
