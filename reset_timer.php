<?php
include "db.php";

$id = $_POST['id'];

// Get original duration
$result = $conn->query("SELECT duration_hours FROM review_schedule WHERE id='$id'");
$row = $result->fetch_assoc();

$fullSeconds = $row['duration_hours'] * 3600;

// Reset timer properly
$conn->query("UPDATE review_schedule 
              SET remaining_seconds='$fullSeconds',
                  status='stopped'
              WHERE id='$id'");
?>