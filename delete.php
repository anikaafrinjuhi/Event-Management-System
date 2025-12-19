
<?php include 'config.php';
$conn->query("DELETE FROM events WHERE id=".$_GET['id']);
header("Location: events.php");
?>
