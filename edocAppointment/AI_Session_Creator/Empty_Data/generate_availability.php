<?php
require_once('../../connection.php');

// Generate availability for next 14 days for all doctors
$result = $database->query("SELECT docid FROM doctor");
$doctors = $result->fetch_all(MYSQLI_ASSOC);

foreach($doctors as $doctor) {
    for($i = 0; $i < 14; $i++) {
        $date = date('Y-m-d', strtotime("+$i days"));
        
        // Skip weekends (Saturday and Sunday)
        if(date('N', strtotime($date)) >= 6) {
            continue;
        }
        
        $start_time = '09:00:00';
        $end_time = '17:00:00';
        
        // Using MySQLi prepared statement
        $stmt = $database->prepare("INSERT INTO doctor_availability 
                                  (docid, available_date, start_time, end_time)
                                  VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", 
            $doctor['docid'],
            $date,
            $start_time,
            $end_time
        );
        $stmt->execute();
        $stmt->close();
    }
}

echo "Generated availability data for all doctors for next 14 days";
?>