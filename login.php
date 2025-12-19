
<?php include 'config.php';
if(isset($_POST['login'])){
  $u=$_POST['username']; $p=$_POST['password'];
  $q=$conn->query("SELECT * FROM users WHERE username='$u' AND password='$p'");
  if($q->num_rows>0){
    $_SESSION['user']=$q->fetch_assoc();
    header("Location: index.php");
  } else echo "Invalid Login";
}
?>
<!DOCTYPE html>
<html><head><link rel="stylesheet" href="style.css"></head>
<body class="center">
<h2>Login</h2>
<form method="post">
<input name="username" placeholder="Username"><br>
<input type="password" name="password" placeholder="Password"><br>
<button name="login">Login</button>
</form>
</body></html>
