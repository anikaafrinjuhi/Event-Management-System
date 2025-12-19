
<?php include 'config.php'; ?>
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
  text-align: left;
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

<br> <br>

<h1>Event List</h1> <br> <br>
<form>
<input name="search" placeholder="Event name">
<input type="date" name="date">
<button>Filter</button> <br> <br> <br>
</form>
<table>
<tr><th>Name</th><th>Place</th><th>Host</th><th>Date</th><th>Action</th></tr>
<?php
$s=$_GET['search']??''; $d=$_GET['date']??'';
$q="SELECT * FROM events WHERE event_name LIKE '%$s%'";
if($d) $q.=" AND event_date='$d'";
$r=$conn->query($q);
while($e=$r->fetch_assoc()){
echo "<tr>
<td>{$e['event_name']}</td>
<td>{$e['event_place']}</td>
<td>{$e['host_name']}</td>
<td>{$e['event_date']}</td>
<td>
<a href='update.php?id={$e['id']}'>Edit</a> |
<a href='delete.php?id={$e['id']}'>Delete</a>
</td></tr>";
}
?>
</table>
<br><br>   
<form action="index.php" method="get" style="display:inline;">
  <button type="submit">Back</button>
</form>

</body>
</html>
 