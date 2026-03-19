<?php
include "db.php";

$id = $_POST['id'];
$seconds = $_POST['seconds'];
$status = $_POST['status'];

$conn->query("UPDATE review_schedule 
              SET remaining_seconds='$seconds', status='$status'
              WHERE id='$id'");
?>