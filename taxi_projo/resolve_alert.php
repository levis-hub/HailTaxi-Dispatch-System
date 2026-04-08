<?php
require_once 'db.php';
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $conn->query("UPDATE emergency_alerts SET status = 'Resolved' WHERE alert_id = '$id'");
}
?>