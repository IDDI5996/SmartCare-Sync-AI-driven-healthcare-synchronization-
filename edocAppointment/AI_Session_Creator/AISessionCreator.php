<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of AISessionCreator
 *
 * @author IDRISAH
 */
class AISessionCreator {

    private $db;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    // Main function to generate recommendations
    public function generateRecommendations() {
        
        // If no historical data exists, use default patterns
        if($this->noHistoricalData()) {
            return $this->createDefaultRecommendations();
        }
        
        // Otherwise proceed with normal analysis
        $history = $this->getHistoricalData();
        $patterns = $this->analyzePatterns($history);
        $availability = $this->getAvailability();
        return $this->createRecommendations($patterns, $availability);
    }
    
    private function noHistoricalData() {
        $result = $this->db->query("SELECT COUNT(*) FROM schedule");
        $row = $result->fetch_row(); // For MySQLi, use fetch_row() or fetch_array()
        return $row[0] == 0;
    }
    
    private function createDefaultRecommendations() {
        // Default recommendation logic when no data exists
        $recommendations = [];
        $availability = $this->getAvailability();
        
        foreach($availability as $slot) {
            $date = $slot['available_date'];
            $day = date('N', strtotime($date));
            
            // Default pattern: recommend morning (9-11) and afternoon (2-4) slots
            $recommended_hours = [9, 10, 11, 14, 15, 16];
            
            foreach($recommended_hours as $hour) {
                if($hour >= (int)date('H', strtotime($slot['start_time'])) && 
                   $hour < (int)date('H', strtotime($slot['end_time']))) {
                    $recommendations[] = [
                        'doctor_id' => $slot['docid'],
                        'doctor_name' => $slot['docname'],
                        'date' => $date,
                        'time' => sprintf('%02d:00:00', $hour),
                        'predicted_demand' => 3, // Default prediction
                        'status' => 'pending'
                    ];
                }
            }
        }
        
        $this->saveRecommendations($recommendations);
        return $recommendations;
    }
    
    private function getHistoricalData() {
        $sql = "SELECT scheduledate, scheduletime, docid, COUNT(*) as count 
            FROM schedule 
            WHERE scheduledate >= DATE_SUB(NOW(), INTERVAL 3 MONTH)
            GROUP BY DATE(scheduledate), HOUR(scheduletime), docid";
        $result = $this->db->query($sql);
        $data = [];
        while($row = $result->fetch_assoc()) {
        $data[] = $row;
        }
        return $data;
    }
    
    private function analyzePatterns($data) {
        $patterns = [];
        
        foreach($data as $row) {
            $hour = date('H', strtotime($row['scheduletime']));
            $day = date('N', strtotime($row['scheduledate'])); // 1-7 (Mon-Sun)
            
            if(!isset($patterns[$day][$hour])) {
                $patterns[$day][$hour] = [
                    'total' => 0,
                    'count' => 0
                ];
            }
            
            $patterns[$day][$hour]['total'] += $row['count'];
            $patterns[$day][$hour]['count']++;
        }
        
        // Calculate averages
        foreach($patterns as $day => $hours) {
            foreach($hours as $hour => $stats) {
                $patterns[$day][$hour]['average'] = $stats['total'] / $stats['count'];
            }
        }
        
        return $patterns;
    }
    
   private function getAvailability() {
        $sql = "SELECT d.docid, d.docname, a.available_date, a.start_time, a.end_time 
            FROM doctor_availability a
            JOIN doctor d ON a.docid = d.docid
            WHERE a.available_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 14 DAY)";
        $result = $this->db->query($sql);
        $data = [];
        while($row = $result->fetch_assoc()) {
        $data[] = $row;
        }
        return $data;
    }
    
    private function createRecommendations($patterns, $availability) {
        $recommendations = [];
        
        foreach($availability as $slot) {
            $day = date('N', strtotime($slot['available_date']));
            $start_hour = date('H', strtotime($slot['start_time']));
            $end_hour = date('H', strtotime($slot['end_time']));
            
            // Check each hour in availability slot
            for($hour = $start_hour; $hour < $end_hour; $hour++) {
                // Check if this time is typically busy
                if(isset($patterns[$day][$hour])) {
                    $demand = $patterns[$day][$hour]['average'];
                    
                    if($demand > 2) { 
                        // If average more than 2 patients
                        $recommendations[] = [
                            'doctor_id' => $slot['docid'],
                            'doctor_name' => $slot['docname'],
                            'date' => $slot['available_date'],
                            'time' => sprintf('%02d:00:00', $hour),
                            'predicted_demand' => $demand
                        ];
                    }
                }
            }
        }
        
        return $recommendations;
    }
    
    private function saveRecommendations($recommendations) {
        $sql = "INSERT INTO ai_session_recommendations 
                (doctor_id, doctor_name, session_date, session_time, predicted_demand, status)
                VALUES (?, ?, ?, ?, ?, 'pending')";
        
        $stmt = $this->db->prepare($sql);
        
        foreach($recommendations as $rec) {
            $stmt->execute([
                $rec['doctor_id'],
                $rec['doctor_name'],
                $rec['date'],
                $rec['time'],
                $rec['predicted_demand']
            ]);
        }
    }

}
