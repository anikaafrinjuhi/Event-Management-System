
<?php include 'config.php';
$id=$_GET['id'];
$e=$conn->query("SELECT * FROM events WHERE id=$id")->fetch_assoc();
if(isset($_POST['update'])){
$conn->query("UPDATE events SET event_name='$_POST[name]',event_place='$_POST[place]',host_name='$_POST[host]',event_date='$_POST[date]' WHERE id=$id");
header("Location: events.php");
}
?>
<form method="post">
<input name="name" value="<?=$e['event_name']?>">
<input name="place" value="<?=$e['event_place']?>">
<input name="host" value="<?=$e['host_name']?>">
<input type="date" name="date" value="<?=$e['event_date']?>">
<button name="update">Update</button>
</form>
