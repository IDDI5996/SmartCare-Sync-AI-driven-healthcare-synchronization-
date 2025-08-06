<!-- generate_history.php -->
<?php
require_once('../../connection.php');

// Generate 3 months of historical appointment data
$doctors = $db->query("SELECT docid FROM doctor")->fetchAll();

foreach($doctors as $doctor) {
    for($i = 90; $i > 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        
        // Skip weekends (optional)
        if(date('N', strtotime($date)) >= 6) continue;
        
        // Create 1-4 appointments per day at random hours
        $appointments = rand(1, 4);
        for($j = 0; $j < $appointments; $j++) {
            $hour = rand(9, 16); // Between 9am and 4pm
            $time = sprintf('%02d:00:00', $hour);
            $nop = rand(1, 3); // 1-3 patients per appointment
            
            $db->query("INSERT INTO schedule 
                       (docid, title, scheduledate, scheduletime, nop)
                       VALUES ({$doctor['docid']}, 'Regular Checkup', '$date', '$time', $nop)");
        }
    }
}

echo "Generated 3 months of historical appointment data";
?>