<?php
//Declare variables to be passed
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE NEA";
if ($conn->query($sql) === TRUE) {
  echo "Database created successfully<br>";
} else {
  echo "Error creating database: " . $conn->error ."<br>";
}

// Close connection
$conn->close();
?>

<?php
//Declare variables to be passed
$db_server = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "NEA";
$conn = "";

//Connect to NEA database
try{
$conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
}
catch(mysqli_sql_exception){
    echo "Could not connect" . $conn->connect_error ."<br>";
}



//Create User table
$sql = "CREATE TABLE USERS (
user_id INT(6) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(30) NOT NULL,
hashed_password VARCHAR(255) NOT NULL
)";

//Check if table created successfully
if ($conn->query($sql) === TRUE){
    echo "Table USERS created successfully<br>";
} else{
    echo "Error creating table: ". $conn->error ."<br>";
}


//Create Events table
$sql = "CREATE TABLE EVENTS (
event_id INT(6) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
date_of_event DATE NOT NULL,
name_of_event VARCHAR(255) NOT NULL,
event_description TEXT NOT NULL,
event_reflection TEXT,
event_tag VARCHAR(255)
)";

//Check if table created successfully
if ($conn->query($sql) === TRUE) {
  echo "Table EVENTS created successfully<br>";
} else {
  echo "Error creating table: " . $conn->error ."<br>";
}


//Create Skills table
$sql = "CREATE TABLE SKILLS (
skills_id INT(6) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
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

//Check if table created successfully
if ($conn->query($sql) === TRUE) {
  echo "Table SKILLS created successfully<br>";
} else {
  echo "Error creating table: " . $conn->error ."<br>";
}


//Create Skills Description table
$sql = "CREATE TABLE SKILLS_DESCRIPTION (
description_id INT(6) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
leadership_description TEXT,
creativity_description TEXT,
teamwork_description TEXT,
initiative_description TEXT,
problem_solving_description TEXT,
organisation_description TEXT,
communication_description TEXT,
public_speaking_description TEXT,
perseverance_description TEXT,
time_management_description TEXT,
planning_and_preparation_description TEXT,
analytical_skills_description TEXT,
practical_skills_description TEXT,
academic_skills_description TEXT,
computing_skills_description TEXT
)";

//Check if table created successfully
if ($conn->query($sql) === TRUE) {
  echo "Table SKILLS_DESCRIPTION created successfully<br>";
} else {
  echo "Error creating table: " . $conn->error ."<br>";
}


//Create Link table
$sql = "CREATE TABLE LINK_TABLE (
link_id INT(6) NOT NULL AUTO_INCREMENT PRIMARY KEY,
user_id INT(6) UNSIGNED,
event_id INT(6) UNSIGNED,
skills_id INT(6) UNSIGNED,
description_id INT(6) UNSIGNED,
FOREIGN KEY (user_id) REFERENCES USERS(user_id),
FOREIGN KEY (event_id) REFERENCES EVENTS(event_id),
FOREIGN KEY (skills_id) REFERENCES SKILLS(skills_id),
FOREIGN KEY (description_id) REFERENCES SKILLS_DESCRIPTION(description_id)
)";

//Check if table created successfully
if ($conn->query($sql) === TRUE) {
  echo "Table LINK_TABLE created successfully<br>";
} else {
  echo "Error creating table: " . $conn->error ."<br>";
}


// Close connection
$conn->close();