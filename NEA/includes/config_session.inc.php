<?php

ini_set('session.use_only_cookies', 1); 
ini_set('session.use_strict_mode', 1); /*Makes sure that the website only uses a session id that has been created by a server in our website also makes the session id more complex when created -> difficult for people to guess the session id*/

session_set_cookie_params([ //Function that allows for changing of cookie attributes
    'lifetime' => 1800, //Lifetime (seconds)
    'domain' => 'localhost', //Domain (XAMPP)
    'path' => '/', //Sub-paths (/ means works on any paths)
    'secure' => true, //Only use this cookie in HTTPS
    'httponly' => true //Avoids the user changing anything about the cookie
]);

session_start();

if(isset($_SESSION["user_id"])){
if (!isset($_SESSION['last_regeneration'])) { //Check if a session variable is created

    regenerate_session_id_loggedin();

} else {
    $interval = 60 * 30; //Time until session id regeneration

    if(time() - $_SESSION['last_regeneration'] >= $interval){ //Check if more than 30 mins have passed

        regenerate_session_id_loggedin();
    }
}
}else{
if (!isset($_SESSION['last_regeneration'])) { //Check if a session variable is created

    regenerate_session_id();

} else {
    $interval = 60 * 30; //Time until session id regeneration

    if(time() - $_SESSION['last_regeneration'] >= $interval){ //Check if more than 30 mins have passed

        regenerate_session_id();
    }
}
}




function regenerate_session_id(){ //Function for modularity
    session_regenerate_id(true); //Regenerate session id

    $_SESSION['last_regeneration'] = time(); //Reset last regeneration variable
}

function regenerate_session_id_loggedin(){ //Function for modularity
    session_regenerate_id(true); //Regenerate session id

    $userId = $_SESSION["user_id"];
    $newSessionId = session_create_id();
    $sessionId = $newSessionId . "_" . $userId;
    session_id($sessionId);

    $_SESSION['last_regeneration'] = time(); //Reset last regeneration variable
}