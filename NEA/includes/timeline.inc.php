<?php

declare(strict_types=1);

require_once 'dbh.inc.php';

function get_data(object $pdo, int $userId): array {

    $query = "SELECT EVENTS.event_id, EVENTS.date_of_event, EVENTS.name_of_event, EVENTS.event_reflection FROM EVENTS INNER JOIN LINK_TABLE ON EVENTS.event_id = LINK_TABLE.event_id INNER JOIN USERS ON LINK_TABLE.user_id = USERS.user_id WHERE USERS.user_id = :user_id ORDER BY EVENTS.date_of_event ASC";

    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



function create_text_areas(array $results){
    $i = 0;
    foreach ($results as $result) {
        if ($i % 2 === 0) {
            $class = 'left-title';
        } else {
            $class = 'right-title';
        }

        // Output event name and date safely
        echo '<h3 class="' . $class . '">' . htmlspecialchars($result['name_of_event']) . '</h3>';
        echo '<h3 class="' . $class . '">' . htmlspecialchars($result['date_of_event']) . '</h3><br>';

        // Textarea with name = event_EVENTID, contains sanitized reflection
        echo '<textarea class="text-area" name="event_' . (int)$result['event_id'] . '">'. htmlspecialchars($result['event_reflection']). '</textarea><br><br><br>';

        $i++;
    }
}


function output_events(object $pdo, int $userId): void {
    $results = get_data($pdo, $userId);
    create_text_areas($results);
}