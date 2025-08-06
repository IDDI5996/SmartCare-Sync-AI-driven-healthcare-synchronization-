<?php
//require 'config.php';
require '../connection.php';
require 'AISessionCreator.php'; // Include your AI creator class

class SessionMaintenance {
    const BUFFER_DAYS = 3;
    
    public function __construct($db) {
        $this->db = $db;
        $this->aiCreator = new AISessionCreator($db);
    }
    
    public function run() {
        $this->archiveExpiredSessions();
        $this->generateNewSessions();
        $this->sendCompletionAlert();
    }

    private function archiveExpiredSessions() {
        // Triple-check we're only archiving truly expired sessions
        $cutoffDate = date('Y-m-d', strtotime('-'.self::BUFFER_DAYS.' days'));
        
        $this->db->beginTransaction();
        
        try {
            // Step 1: Verify sessions to be archived
            $toArchive = $this->db->query(
                "SELECT COUNT(*) FROM schedule 
                 WHERE scheduledate < '$cutoffDate'"
            )->fetchColumn();
            
            // Step 2: Archive with verification
            $this->db->exec(
                "INSERT INTO session_archive 
                 SELECT * FROM schedule 
                 WHERE scheduledate < '$cutoffDate'"
            );
            
            $archivedCount = $this->db->query(
                "SELECT COUNT(*) FROM session_archive 
                 WHERE archive_date = CURDATE()"
            )->fetchColumn();
            
            // Step 3: Only delete if archive succeeded
            if ($archivedCount == $toArchive) {
                $this->db->exec(
                    "DELETE FROM schedule 
                     WHERE scheduledate < '$cutoffDate'"
                );
            }
            
            $this->db->commit();
        } catch (Exception $e) {
            $this->db->rollBack();
            $this->sendErrorAlert($e);
        }
    }

    private function generateNewSessions() {
        // Step 1: Get AI recommendations
        $recommendations = $this->aiCreator->generateRecommendations();
        
        // Step 2: Auto-approve high confidence ones
        foreach ($recommendations as $rec) {
            if ($this->shouldAutoApprove($rec)) {
                $this->createSession($rec);
                
                // Mark as auto-approved in recommendations table
                $this->db->query(
                    "UPDATE ai_session_recommendations 
                     SET status = 'auto_approved' 
                     WHERE doctor_id = {$rec['doctor_id']} 
                     AND session_date = '{$rec['date']}' 
                     AND session_time = '{$rec['time']}'"
                );
            }
        }
    }
    
    private function shouldAutoApprove($recommendation) {
        // Example auto-approval rules:
        // 1. Predicted demand > 3 patients
        // 2. Time is between 9AM-4PM
        // 3. No existing session at that time
        
        $hour = date('H', strtotime($recommendation['time']));
        $hasConflict = $this->db->query(
            "SELECT COUNT(*) FROM schedule 
             WHERE docid = {$recommendation['doctor_id']} 
             AND scheduledate = '{$recommendation['date']}' 
             AND ABS(TIMESTAMPDIFF(HOUR, scheduletime, '{$recommendation['time']}')) < 2"
        )->fetchColumn();
        
        return ($recommendation['predicted_demand'] > 3 && 
               $hour >= 9 && $hour <= 16 &&
               !$hasConflict);
    }
    
    private function createSession($recommendation) {
        $this->db->query(
            "INSERT INTO schedule 
             (docid, title, scheduledate, scheduletime, nop) 
             VALUES (
                {$recommendation['doctor_id']}, 
                'AI-Generated Session', 
                '{$recommendation['date']}', 
                '{$recommendation['time']}', 
                {$recommendation['predicted_demand']}
             )"
        );
    }
    
    // ... (keep other methods) ...
}

// Usage
require '../connection.php';
$db = $database;

?>