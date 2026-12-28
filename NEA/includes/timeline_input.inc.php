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
    foreach ($_POST as $textareaName => $reflectionText) {
// Only process textareas with names starting with 'event_'
if (substr($textareaName, 0, 6) === 'event_') {

    $eventId = (int) str_replace('event_', '', $textareaName);
    $reflectionClean = htmlspecialchars($reflectionText, ENT_QUOTES, 'UTF-8');

    $query = "UPDATE EVENTS INNER JOIN LINK_TABLE ON EVENTS.event_id = LINK_TABLE.event_id SET EVENTS.event_reflection = :reflection WHERE EVENTS.event_id = :event_id AND LINK_TABLE.user_id = :user_id";

    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':reflection', $reflectionClean, PDO::PARAM_STR);
    $stmt->bindParam(':event_id', $eventId, PDO::PARAM_INT);
    $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $stmt->execute();
}
    }

    // Redirect back to timeline after update
    header('Location: ../timeline.php?update=success');
    exit();
} else {
    header('Location: ../timeline.php');
    exit();
}