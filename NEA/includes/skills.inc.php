<?php

declare(strict_types=1);

require_once 'dbh.inc.php';

function get_data(object $pdo, string $skill, int $userId){

    $skillColumn = "SKILLS.$skill";
    $descColumn = "SKILLS_DESCRIPTION.{$skill}_description";

    $query = "SELECT EVENTS.event_id, EVENTS.name_of_event, $skillColumn AS skill, $descColumn AS skill_description, USERS.user_id FROM ((((EVENTS INNER JOIN LINK_TABLE ON EVENTS.event_id = LINK_TABLE.event_id) INNER JOIN SKILLS ON LINK_TABLE.skills_id = SKILLS.skills_id) INNER JOIN SKILLS_DESCRIPTION ON LINK_TABLE.description_id = SKILLS_DESCRIPTION.description_id) INNER JOIN USERS ON LINK_TABLE.user_id = USERS.user_id) WHERE USERS.user_id = :userid;";
    
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":userid", $userId);
    $stmt->execute();

    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $results;
    }


function create_text_areas(array $results, string $skill, string $class){
    $i = 0;
    foreach ($results as $result) {

    if ($result['skill'] == 1 && $class == 'left-title') {
/*
        if ($i % 2 === 0) {
            $class = 'left-title';
        } else {
            $class = 'right-title';
        }*/

        if ($result['skill_description'] == NULL){
            $output = '';
        }else{
            $output = htmlspecialchars($result['skill_description']);
        }


        echo '<h3 class="' . $class . '">' . $result['name_of_event'] . '</h3><br>';
        echo '<textarea class="text-area-left" name="event_' . (int)$result['event_id'] ."_". $skill . '">'. $output . '</textarea><br><br><br>';

    }
    elseif ($result['skill'] == 1 && $class == 'right-title') {
        
        if ($result['skill_description'] == NULL){
            $output = '';
        }else{
            $output = htmlspecialchars($result['skill_description']);
        }

        echo '<h3 class="' . $class . '">' . $result['name_of_event'] . '</h3><br>';
        echo '<textarea class="text-area-right" name="event_' . (int)$result['event_id'] ."_". $skill . '">'. htmlspecialchars($result['skill_description']). '</textarea><br><br><br>';
    }
}
}

function output_skills(object $pdo, string $skill, string $class, int $userId){
    $results = get_data($pdo, $skill, $userId);

    create_text_areas($results, $skill, $class);
}