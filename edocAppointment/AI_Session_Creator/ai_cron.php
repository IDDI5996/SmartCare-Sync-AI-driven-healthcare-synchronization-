<?php
require_once('../connection.php');
require_once('AISessionCreator.php');

$ai = new AISessionCreator($database);  // Use $database here
$ai->generateRecommendations();
?>
