<?php

include "./connect_db.php";
$id = $_GET['updateid'];
$sql = "SELECT * FROM users WHERE id = $id";
$res = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($res);
$name = $row['name'];
$email = $row['email'];
$mobile = $row['mobile'];
$password = $row['password'];
if(isset($_POST['send'])){
    $name= $_POST['name'];
    $email= $_POST['email'];
    $mobile= $_POST['mobile'];
    $password= $_POST['password'];

    $sql = "UPDATE users SET id='$id',name='$name',email='$email',mobile='$mobile',password='$password' WHERE id='$id'";
    $res = mysqli_query($con, $sql);
    if(mysqli_error($con)){
        echo "Error: ". mysqli_error($con);
    }else{
        echo "USER ID UPDATED";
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
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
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
        <h2>UPDATE YOUR INFORMATION</h2>
    <form method="post" >
        <div class="mb-3">
            <label>Name</label>
            <input value="<?php echo $name; ?>" type="text" class="form-control" name="name" placeholder="Enter your name">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input value="<?php echo $email; ?>" type="email" class="form-control" name="email" placeholder="Enter your email">
        </div>
        <div class="mb-3">
            <label>Mobile</label>
            <input value="<?php echo $mobile; ?>" type="text" class="form-control" name="mobile" placeholder="Enter your number mobile">
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input value="<?php echo $password; ?>" type="text" class="form-control" name="password" placeholder="Enter your password">
        </div>
        <button type="submit" name="send" class="btn btn-primary">UPDATE</button>
        <button type="submit" class="btn btn-primary"><a class="text-light text-decoration-none " href="index.php">RETURN</a></button>
    </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  </body>
</html>