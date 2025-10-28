<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$showError=false;
 $showAlert=false;
if($_SERVER["REQUEST_METHOD"]=="POST")
{
    include 'partial/_dbconnect.php';
    $username=$_POST["username"];
    $password=$_POST["password"];
    $cpassword=$_POST["cpassword"];
    //$exists=false;

    $existsSql="select * from users where username='$username'";
    $result=mysqli_query($conn,$existsSql);
    $numExistRows=mysqli_num_rows($result);
    if($numExistRows>0)
    {
      //$exists=true;
      $showError="username already exits";

    }
    else
    {
      $exists=false;


    if(($password==$cpassword))
    {
        $hash=password_hash($password,PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, password, dt) VALUES ('$username', '$hash', current_timestamp())";
        $result=mysqli_query($conn,$sql);
        if ($result) {
          $showAlert = true;
        } else {
            die("Insert failed: " . mysqli_error($conn));
        }
        
    }
    else
    {
        $showError="Password do not match or username already exits";
    }    }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SignUp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
  </head>
  <body>
    <?php require 'partial/_nav.php' ?>

    <?php
if($showAlert)
{
echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
  <strong>Success!</strong> Your account is created and you can login
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>';}
?>

<?php
if($showError)
{
echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <strong>Error!</strong> '.$showError.'
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>';}
?>



    <div class="container my-4">
        <h1 class="text-center">Sign Up to Our Website</h1>
        <form action="/ram/loginSystem/signup.php" method="post">
  <div class="mb-3 col-md-6">
    <label for="username" class="form-label">Username</label>
    <input type="text" class="form-control" id="username" name="username" aria-describedby="emailHelp" maxlength="20">
    
  </div>
  <div class="mb-3 col-md-6">
    <label for="password" class="form-label">Password</label>
    <input type="password" class="form-control" id="password" name="password" maxlength="20">
  </div>
  <div class="mb-3 col-md-6">
  <label for="cpassword" class="form-label">Confirm Password</label>
  <input type="password" class="form-control" id="cpassword" name="cpassword">
    <div id="emailHelp" class="form-text">Make sure to type the same password</div>
  </div>
  <button type="submit" class="btn btn-primary col-md-6">SignUp</button>
</form>
    </div>

    <?php include 'partial/_footer.php'; ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
  </body>
</html>
