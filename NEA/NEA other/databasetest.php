
<?php
$db_server = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "NEA";
$conn = "";

try{
$conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
}
catch(mysqli_sql_exception){
    echo "Could not connect" . $conn->connect_error;
}

$sql = "CREATE TABLE LINK_TABLE (
link_id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
user_id INT(6) UNSIGNED,
event_id INT(6) UNSIGNED,
skills_id INT(6) UNSIGNED,
description_id INT(6) UNSIGNED,
FOREIGN KEY (user_id) REFERENCES `USER`(user_id),
FOREIGN KEY (event_id) REFERENCES EVENTS(event_id),
FOREIGN KEY (skills_id) REFERENCES SKILLS(skills_id),
FOREIGN KEY (description_id) REFERENCES SKILLS_DESCRIPTION(description_id)
)";



if ($conn->query($sql) === TRUE) {
  echo "Table LINK_TABLE created successfully";
} else {
  echo "Error creating table: " . $conn->error;
}

$conn->close();


/*
  $db_server = "localhost";
  $db_user = "root";
  $db_pass = "19December";
  $db_name = "mydb";
  $conn = "";

  try{
  $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
  }
  catch(mysqli_sql_exception){
      echo "Could not connect" . $conn->connect_error;
  }


$servername = "localhost";
$username = "root";
$password = "19December";

// Create connection
$conn = new mysqli($servername, $username, $password);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE NEA";
if ($conn->query($sql) === TRUE) {
  echo "Database created successfully";
} else {
  echo "Error creating database: " . $conn->error;
}

// Close connection
$conn->close();


$sql = "CREATE DATABASE NEA";
if ($conn->query($sql) === TRUE) {
  echo "Database created successfully";
} else {
  echo "Error creating database: " . $conn->error;
}


    $db_server = "localhost";
    $db_user = "root";
    $db_pass = "19December";
    $db_name = "NEA";
    $conn = "";

    try{
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    }
    catch(mysqli_sql_exception){
        echo "Could not connect <br>";
    }

    $sql = "CREATE TABLE USER (
user_id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(30) NOT NULL,
hashed_password VARCHAR(30) NOT NULL,
light_mode BOOLEAN
)";

if ($conn->query($sql) === TRUE){
    echo "Table USER created successfully ";
} else{
    echo "Error creating table: ". $conn->error;
}


$sql = "CREATE TABLE LINK_TABLE (
link_id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
user_id INT(6),
event_id INT(6),
skills_id INT(6),
description_id INT(6),
FOREIGN KEY (user_id) REFERENCES USER(user_id),
FOREIGN KEY (event_id) REFERENCES EVENTS(event_id),
FOREIGN KEY (skills_id) REFERENCES SKILLS(skills_id),
FOREIGN KEY (description_id) REFERENCES SKILLS_DESCRIPTION(description_id)
)";

if ($conn->query($sql) === TRUE) {
  echo "Table LINK_TABLE created successfully";
} else {
  echo "Error creating table: " . $conn->error;
}


$sql = "CREATE TABLE SKILLS (
skills_id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
leadership BOOLEAN,
creativity BOOLEAN,
teamwork BOOLEAN,
initiative BOOLEAN,
problem_solving BOOLEAN,
organisation BOOLEAN,
communication BOOLEAN,
public_speaking BOOLEAN,
perseverance BOOLEAN,
time_management BOOLEAN,
planning_and_preparation BOOLEAN,
analytical_skills BOOLEAN,
practical_skills BOOLEAN,
academic_skills BOOLEAN,
computing_skills BOOLEAN
)";

if ($conn->query($sql) === TRUE) {
  echo "Table SKILLS created successfully";
} else {
  echo "Error creating table: " . $conn->error;
}


$conn->close();

$sql = "CREATE TABLE EVENTS (
event_id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
date_of_event DATE NOT NULL,
name_of_event VARCHAR(300) NOT NULL,
event_description VARCHAR(5000) NOT NULL,
event_reflection VARCHAR(5000) NOT NULL,
event_colour VARCHAR(30) NOT NULL
)";

if ($conn->query($sql) === TRUE) {
  echo "Table EVENTS created successfully";
} else {
  echo "Error creating table: " . $conn->error;
}
  
$sql = "CREATE TABLE SKILLS_DESCRIPTION (
description_id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
leadership_description VARCHAR(1000),
creativity_description VARCHAR(1000),
teamwork_description VARCHAR(1000),
initiative_description VARCHAR(1000),
problem_solving_description VARCHAR(1000),
organisation_description VARCHAR(1000),
communication_description VARCHAR(1000),
public_speaking_description VARCHAR(1000),
perseverance_description VARCHAR(1000),
time_management_description VARCHAR(1000),
planning_and_preparation_description VARCHAR(1000),
analytical_skills_description VARCHAR(1000),
practical_skills_description VARCHAR(1000),
academic_skills_description VARCHAR(1000),
computing_skills_description VARCHAR(1000)
)";

if ($conn->query($sql) === TRUE) {
  echo "Table SKILLS_DESCRIPTION created successfully";
} else {
  echo "Error creating table: " . $conn->error;
}
*/
