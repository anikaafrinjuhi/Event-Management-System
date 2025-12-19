
<?php
$conn = new mysqli("localhost","root","","event_system");
if($conn->connect_error){ die("DB Error"); }
session_start();
?>
