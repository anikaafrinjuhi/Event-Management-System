
<?php include 'config.php';
if(isset($_POST['add'])){
$conn->query("INSERT INTO progress VALUES(NULL,$_POST[event],'$_POST[task]','$_POST[status]')");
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

<h1>Event Progress</h1> <br> <br>
<form method="post">
<select name="event">
<?php $r=$conn->query("SELECT * FROM events");
while($e=$r->fetch_assoc()) echo "<option value='{$e['id']}'>{$e['event_name']}</option>"; ?>
</select>
<input name="task" placeholder="Task">
<select name="status"><option>Done</option><option>Not Done</option></select>
<button name="add">Add</button> <br> <br> <br>
</form>
<table border=1>
<tr><th>Event</th><th>Task</th><th>Status</th></tr>
<?php
$q=$conn->query("SELECT progress.*,events.event_name FROM progress JOIN events ON events.id=progress.event_id");
while($p=$q->fetch_assoc())
echo "<tr><td>{$p['event_name']}</td><td>{$p['task']}</td><td>{$p['status']}</td></tr>";
?>
</table>
 <br><br>   
<form action="index.php" method="get" style="display:inline;">
  <button type="submit">Back</button>
</form>
</body>
</html>