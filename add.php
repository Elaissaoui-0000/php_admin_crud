<?php

include "./connect_db.php";

if(isset($_POST['send'])){
    $name= mysqli_real_escape_string($con, $_POST['name']);
    $email= mysqli_real_escape_string($con, $_POST['email']);
    $mobile= mysqli_real_escape_string($con,  $_POST['mobile']);
    $password= mysqli_real_escape_string($con, $_POST['password']);

    $sql = "INSERT INTO users(name,email,mobile,password) VALUES('$name','$email','$mobile','$password')";
    if(empty($name)){
        echo "Please enter the name";
    }elseif(empty($email)){
        echo "Please enter the email";
    }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo "Please enter the email correct!!";
    }elseif(empty($mobile)){
        echo "Please enter the mobile";
    }elseif(empty($password)){
        echo "Please enter the password";
    }else{
        $res = mysqli_query($con, $sql);
        if(mysqli_error($con)){
            echo "Error: ". mysqli_error($con);
        }else{
            header("location: index.php");
        };
    }
}

?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Index page || admin</title>
  </head>
  <body>
    <!-- As a heading -->
    <nav class="navbar navbar-expand-lg navbar-light bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand text-light " target="_self" href="index.php">DASHBOARD</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarText">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active text-light " aria-current="page" target="_self" href="add.php">ADD</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
    <div class="container my-5">
    <form method="post" >
        <div class="mb-3">
            <label>Name</label>
            <input type="text" class="form-control" name="name" placeholder="Enter your name">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" class="form-control" name="email" placeholder="Enter your email">
        </div>
        <div class="mb-3">
            <label>Mobile</label>
            <input type="number" min="0" class="form-control" name="mobile" placeholder="Enter your number mobile">
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" class="form-control"  id="password" name="password" placeholder="Enter your password">
        </div>
        <button type="submit" name="send" class="btn btn-primary">Submit</button>
    </form>
    </div>
    <script src="./assets/js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  </body>
</html>