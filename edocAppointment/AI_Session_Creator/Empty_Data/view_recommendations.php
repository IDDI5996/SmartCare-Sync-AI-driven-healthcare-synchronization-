<?php
require '../classes/AISessionCreator.php';

$db = new Database();
$creator = new AISessionCreator($db);

$pending = $creator->getPendingRecommendations();

foreach ($pending as $rec) {
    echo "<div class='recommendation'>";
    echo "<h3>{$rec['doctor_name']} - {$rec['session_date']} at {$rec['session_time']}</h3>";
    echo "<p>Predicted demand: {$rec['predicted_demand']}</p>";
    echo "<a href='approve_recommendation.php?id={$rec['id']}'>Approve</a>";
    echo "</div>";
}
?>