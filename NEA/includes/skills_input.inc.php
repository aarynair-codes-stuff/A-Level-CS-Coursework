<?php
declare(strict_types=1);

require_once 'dbh.inc.php';
require_once 'config_session.inc.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Loop through submitted textareas
    foreach ($_POST as $textareaName => $descriptionText) {
        
// Only process textareas with names starting with 'event_'
        if (substr($textareaName, 0, 6) === 'event_') {

            $eventId = (int) str_replace('event_', '', $textareaName);
            $descriptionClean = htmlspecialchars($descriptionText, ENT_QUOTES, 'UTF-8');

            $skill = substr($textareaName, 8);
            $descColumn = "SKILLS_DESCRIPTION.{$skill}_description";

            $query = "UPDATE EVENTS INNER JOIN LINK_TABLE ON EVENTS.event_id = LINK_TABLE.event_id INNER JOIN SKILLS_DESCRIPTION ON SKILLS_DESCRIPTION.description_id = LINK_TABLE.event_id SET $descColumn = :skill_description WHERE EVENTS.event_id = :event_id AND LINK_TABLE.user_id = :user_id";

            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':skill_description', $descriptionClean, PDO::PARAM_STR);
            $stmt->bindParam(':event_id', $eventId, PDO::PARAM_INT);
            $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
            $stmt->execute();
        }
    }

    // Redirect back to timeline after update
    header('Location: ../skills.php?update=success');
    exit();
} else {
    header('Location: ../skills.php');
    exit();
}