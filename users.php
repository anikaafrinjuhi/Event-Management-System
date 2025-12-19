
<?php include 'config.php'; ?>
<table border=1>
<tr><th>Name</th><th>Username</th><th>Role</th></tr>
<?php
$r=$conn->query("SELECT * FROM users");
while($u=$r->fetch_assoc())
echo "<tr><td>{$u['name']}</td><td>{$u['username']}</td><td>{$u['role']}</td></tr>";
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


</style>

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
<br> <br>
<h2>Users</h2>

</table>
<br> <br>
 <form action="index.php" method="get" style="display:inline;">
  <button type="submit">Back</button>
</form>
</body>
</html>
