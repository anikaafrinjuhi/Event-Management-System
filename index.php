
<?php include 'config.php';
if(!isset($_SESSION['user'])) header("Location: login.php");
if(isset($_POST['add'])){
$conn->query("INSERT INTO events VALUES(NULL,'$_POST[name]','$_POST[place]','$_POST[host]','$_POST[date]')");
}
?>
<!DOCTYPE html>
<html><head><link rel="stylesheet" href="style.css"></head>
<body>

<style>
body {
  margin: 0;
  padding: 0;
  font-family: Arial, sans-serif;
}

h1, h2, p {
  margin: 10px;
}

/* Navbar */
ul {
  list-style-type: none;
  margin: 0;
  padding: 0;
  background-color: #333333;
  display: flex;
}

/* Push right-side items */
.right {
  margin-left: auto;
}

ul li a {
  display: block;
  color: white;
  padding: 14px 16px;
  text-decoration: none;
}

ul li a:hover {
  background-color: #111111;
}

h1 {
  text-align: center;
}

</style>
</head>

<body>

<!-- Navbar -->
<ul>
  <!-- Right-side menu -->
  <li class="right"><a href="index.php">Home</a></li>
  <li><a href="events.php">View Events</a></li>
  <li><a href="progress.php">Event Progress</a></li>
  <li><a href="users.php">Users</a></li>
  <li><a href="logout.php">Logout</a></li>
</ul>

<br> <h1>Event Management System</h1>
 
<br> <br> <br>
<h2>Create Event</h2>

<br>
<form method="post">
  <input name="name" placeholder="Event Name" required>
  <input name="place" placeholder="Event Place" required>
  <input name="host" placeholder="Host Name" required>
  <input type="date" name="date" required> <br> <br>
  <button name="add">Create</button>
</form>

</body>
</html>

  
