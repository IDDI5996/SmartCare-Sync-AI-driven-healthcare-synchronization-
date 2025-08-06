<!-- reject.php -->
<?php
require_once('../connection.php');

$id = $_GET['id'];
$database->query("UPDATE ai_session_recommendations SET status='rejected' WHERE id=$id");

header("Location: admin_dashboard.php");
?>