<!-- approve.php -->
<?php
session_start();

if(isset($_SESSION["user"])){
    if(($_SESSION["user"])=="" or $_SESSION['usertype']!='a'){
        header("location: ../login.php");
    }
}else{
    header("location: ../login.php");
}
require_once('../connection.php');

$id = $_GET['id'];

// Get recommendation
$rec = $database->query("
    SELECT ar.*, s.sname, d.docname
    FROM ai_session_recommendations ar
    JOIN doctor d ON ar.doctor_id = d.docid
    JOIN specialties s ON d.specialties = s.id
    WHERE ar.id = $id
")->fetch_assoc();

// Create actual session
if ($rec) {
    $database->query("INSERT INTO schedule (docid, title, scheduledate, scheduletime, nop)
        VALUES ({$rec['doctor_id']}, '{$database->real_escape_string($rec['sname'])}', 
               '{$rec['session_date']}', '{$rec['session_time']}', {$rec['predicted_demand']})");
    
    // Update recommendation status
    $database->query("UPDATE ai_session_recommendations SET status='approved' WHERE id=$id");
    
    // Redirect with doctor name
    $doctorName = urlencode($rec['docname']);
    header("Location: admin_dashboard.php?approved=1&doctor_name=$doctorName");
    exit();
} else {
    // If recommendation not found, redirect normally
    header("Location: admin_dashboard.php");
    exit();
}
?>
