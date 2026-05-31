<?php
include "config.php";
session_start();

if($_SERVER["REQUEST_METHOD"]=="POST"){
  $u = $_POST['username'];
  $p = $_POST['password'];

  $q = mysqli_query($conn,"SELECT * FROM users WHERE username='$u' AND password='$p'");
  if(mysqli_num_rows($q)==1){
    $_SESSION['login']=true;
    header("Location: form.php");
    exit;
  } else {
    $error = "Invalid username or password";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <link rel="stylesheet" href="style.css">

</head>
<body>

<div class="box">
  <h2>Login</h2>

  <?php if(isset($error)){ ?>
    <p style="color:red; text-align:center;"><?php echo $error; ?></p>
  <?php } ?>

  <form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>
</div>

<div class="powered">
   Powered by Amrrish S.R and Sarveshh I.I
</div>

</body>
</html>
