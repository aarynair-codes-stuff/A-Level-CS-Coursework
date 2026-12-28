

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


if ($conn->query($sql) === TRUE) {
  $last_id = $conn->insert_id;
  echo "New record created successfully. Last inserted ID is: " . $last_id;
} else {
  echo "Error: " . $sql . $conn->error;    }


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
,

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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Welcome</h1>

    <label>username: </label>
    <input id = "username"><br><br>
    <button id = "submituser">submit</button>
    <p id = "usernamevalid"></p>

    <label>password: </label>
    <input id = "password"><br><br>
    <label>confirm password: </label>
    <input id = 'confirmpassword'><br><br>
    <button id = "submitpassword">submit</button>
    <p id = "passwordvalid"></p>

    <script src="validation.js"></script>

</body>
</html>

    table{
        border-collapse: collapse;
    }
    tr{
        margin: 10px auto;
        background-color: #dee2fb;
        height: 250px;
        width: 100%;
        font-size: large;
    }      
    td {
        border-bottom: 100px solid #060a2e;
    }

    $sql = "INSERT INTO user_id (firstname, lastname, email)
VALUES ('John', 'Doe', 'john@example.com')";

if ($conn->query($sql) === TRUE) {
  echo "New record created successfully";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

    <!--<script>
function replaceMonth() {
    const container = document.getElementById("2");

    // Create wrapper
    const wrapper = document.createElement("div");

    // Month heading
    const heading = document.createElement("h2");
    heading.textContent = "February";
    wrapper.appendChild(heading);

    // Table
    const table = document.createElement("table");

    let day = 1;

    // February layout: 5 rows, 7 columns
    for (let row = 0; row < 5; row++) {
        const tr = document.createElement("tr");

        for (let col = 0; col < 7; col++) {
            const td = document.createElement("td");

            if ((row === 0 && col < 5) || day > 28) {
                // Empty cells
                td.textContent = "";
            } else {
                const form = document.createElement("form");
                form.action = "inputform.php";
                form.method = "GET";

                const hidden = document.createElement("input");
                hidden.type = "hidden";
                hidden.name = "date";
                hidden.value = `${day}${getOrdinal(day)} of Feb`;

                const submit = document.createElement("input");
                submit.type = "submit";
                submit.value = `${day}${getOrdinal(day)}`;

                form.appendChild(hidden);
                form.appendChild(submit);
                td.appendChild(form);

                day++;
            }

            tr.appendChild(td);
        }

        table.appendChild(tr);
    }

    wrapper.appendChild(table);

    // Replace all child nodes of div#2
    container.replaceChildren(wrapper);
}

// Helper for st / nd / rd / th
function getOrdinal(n) {
    if (n > 3 && n < 21) return "th";
    switch (n % 10) {
        case 1: return "st";
        case 2: return "nd";
        case 3: return "rd";
        default: return "th";
    }
}
</script>

<script>
    // Function to return the correct ordinal suffix for a day
// For example: 1 → "st", 2 → "nd", 3 → "rd", 4 → "th"
function ordinal(n) {
    // Special case: 11, 12, 13 always end with "th"
    if (n >= 11 && n <= 13) return "th";

    // Check last digit of the number using modulo operator
    if (n % 10 === 1) return "st";  // 1, 21, 31 → "st"
    if (n % 10 === 2) return "nd";  // 2, 22 → "nd"
    if (n % 10 === 3) return "rd";  // 3, 23 → "rd"

    // All other numbers get "th"
    return "th";
}

// Function to create a table cell (<td>) containing a clickable day button
// Each day is wrapped in a form to submit its date to inputform.php
function createDayCell(day, monthName) {
    // 1. Create a table cell (<td>) to hold the day
    const td = document.createElement("td");

    // 2. Create a form element for this day
    const form = document.createElement("form");
    form.method = "GET";           // Use GET method for the form
    form.action = "inputform.php"; // Submit to inputform.php

    // 3. Create a hidden input to store the full date
    const hidden = document.createElement("input");
    hidden.type = "hidden";                  // Hidden from user
    hidden.name = "date";                    // Form field name
    hidden.value = day + ordinal(day) + " of " + monthName; // Full date text

    // 4. Create the submit button that shows the day with ordinal
    const submit = document.createElement("input");
    submit.type = "submit";                  // Make it clickable
    submit.value = day + ordinal(day);       // Button text: e.g. "1st"

    // 5. Add hidden input and button to the form
    form.appendChild(hidden);
    form.appendChild(submit);

    // 6. Add the form to the table cell
    td.appendChild(form);

    // 7. Return the completed table cell
    return td;
}



function replaceJanuary() {
    // 1. Select the container div where the calendar will be displayed
    const container = document.getElementById("2");

    // 2. Create a heading element (<h2>) for the month title
    const heading = document.createElement("h2");
    heading.textContent = "January 2026"; // Set the heading text

    // 3. Create a table element for the calendar grid
    const table = document.createElement("table");

    // 4. Define the calendar layout using a 2D array
    // null = empty cell, numbers = actual days
    const rows = [
        [null,null,null,null,1,2,3],
        [4,5,6,7,8,9,10],
        [11,12,13,14,15,16,17],
        [18,19,20,21,22,23,24],
        [25,26,27,28,29,30,31]
    ];

    // 5. Loop through each week in the calendar
    for (let i = 0; i < rows.length; i++) {
        const tr = document.createElement("tr"); // Create a table row

        // 6. Loop through each day in the week
        for (let j = 0; j < rows[i].length; j++) {
            if (rows[i][j] === null) {
                // 6a. If the cell is null, create an empty <td>
                tr.appendChild(document.createElement("td"));
            } else {
                // 6b. If the cell is a day, create a clickable day cell
                tr.appendChild(createDayCell(rows[i][j], "January"));
            }
        }

        // 7. Append the completed row to the table
        table.appendChild(tr);
    }

    // 8. Replace any existing content in the container with the new heading and table
    container.replaceChildren(heading, table);
}
</script>-->

@import url('https://fonts.googleapis.com/css2?family=Hanken+Grotesk:ital,wght@0,100..900;1,100..900&display=swap');

body{
  background-color: #070a2a;
  font-family: 'Hanken Grotesk', sans-serif;
  text-align: center
}

form{
  color: #0b0e2e;
}

div{
  display: inline-block;
  margin: 10px auto;
  background-color: #dee2fb;
  height: 250px;
  width: 750px;
  font-size: large;
}

#Reg{
  color: aliceblue;
  font-size: 75px;
}

#Submit{
  background-color: #7c90ea;
  border-radius: 20px;
  font-size: large;
  border-color: #7c90ea;
  border-style: hidden;
  padding: 10px;
}

input[type="text"], textarea {
  background-color : #6c718c; 
  border: 1px solid black;
  box-shadow: none;
}

input[type=""]{
  background-color : #6c718c; 
  border: 1px solid black;
  box-shadow: none;
 }


a{
  position: static;
  font-size: 40px;
}

a:link {
  color: #b5c4fa;
  background-color: transparent;
  text-decoration: underline;
}

a:visited {
  color: #b5c4fa;
  background-color: transparent;
  text-decoration: none;
}

a:hover {
  color: #7c90ea;
  background-color: transparent;
  text-decoration: underline;
}

a:active {
  color: white;
  background-color: transparent;
  text-decoration: underline;
}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendar</title>
    <link rel="stylesheet" href="calendarteststylesheet.css">
    <script src="day.js"></script>


</head>
<body>
    <h1 id="calendar">Calendar</h1>


    <div id="2">
        <h2>February</h2>
        <table>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="1st of Feb">
                <input type="submit" value="1st"></td></form>
            </tr>
            <tr>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="2nd of Feb">
                <input type="submit" value="2nd"></td></form>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="3rd of Feb">
                <input type="submit" value="3rd"></td></form>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="4th of Feb">
                <input type="submit" value="4th"></td></form>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="5th of Feb">
                <input type="submit" value="5th"></td></form>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="6th of Feb">
                <input type="submit" value="6th"></td></form>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="7th of Feb">
                <input type="submit" value="7th"></td></form>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="8th of Feb">
                <input type="submit" value="8th"></td></form>
            </tr>
            <tr>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="9th of Feb">
                <input type="submit" value="9th"></td></form>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="10th of Feb">
                <input type="submit" value="10th"></td></form>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="11th of Feb">
                <input type="submit" value="11th"></td></form>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="12th of Feb">
                <input type="submit" value="12th"></td></form>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="13th of Feb">
                <input type="submit" value="13th"></td></form>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="14th of Feb">
                <input type="submit" value="14th"></td></form>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="15th of Feb">
                <input type="submit" value="15th"></td></form>
            </tr>
            <tr>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="16th of Feb">
                <input type="submit" value="16th"></td></form>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="17th of Feb">
                <input type="submit" value="17th"></td></form>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="18th of Feb">
                <input type="submit" value="18th"></td></form>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="19th of Feb">
                <input type="submit" value="19th"></td></form>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="20th of Feb">
                <input type="submit" value="20th"></td></form>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="21th of Feb">
                <input type="submit" value="21th"></td></form>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="22th of Feb">
                <input type="submit" value="22th"></td></form>
            </tr>
            <tr>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="23th of Feb">
                <input type="submit" value="23th"></td></form>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="24th of Feb">
                <input type="submit" value="24th"></td></form>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="25th of Feb">
                <input type="submit" value="25th"></td></form>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="26th of Feb">
                <input type="submit" value="26th"></td></form>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="27th of Feb">
                <input type="submit" value="27th"></td></form>
                <form action="inputform.php" method="GET"><td><input type="hidden" id="date" name="date" value="28th of Feb">
                <input type="submit" value="28th"></td></form>
                <td></td>
            </tr>
        </table>

        <button><</button>
        <button>></button>

            <div id="1">Original Content</div>
    <button onclick="replaceElement('2')">Replace Element</button>
    <script>
        function replaceElement(x) {
            let newElement = document.createElement('div');
            newElement.textContent = 'New Content';
            document.getElementById(x).replaceWith(newElement);
            document.getElementById(x).id = Str(Number(x) -1);
        }
    </script>

        <script></script>

    </div>
</body>
</html>

    <?php
    /*function get_data(object $pdo, string $skill){
    $query = "SELECT EVENTS.date_of_event, EVENTS.name_of_event, EVENTS.event_reflection, 
    SKILLS.:skill FROM ((EVENTS INNER JOIN LINK_TABLE ON EVENTS.event_id = LINK_TABLE.event_id) 
    INNER JOIN SKILLS ON LINK_TABLE.skills_id = SKILLS.skills_id);";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":skill", $skill);
    $stmt->execute();

    $results = $stmt->fetch(PDO::FETCH_ASSOC);
    return $results;
    }

    function output_text_areas(array|bool $results, string $skill, string $class){
        $i = 0;
        foreach ($results as $result){
            if ($result[$skill] == 1 && ($i % 2)==0) {
                echo '<h3 class="left-title">' . $result['name_of_event'] . '</h3><br>';
                echo '<textarea name="' . $result['name_of_event'] . '">' . $result[$skill.'_description'] . '</textarea>';

            } elseif($result[$skill] == 1 && ($i % 2)!=0){
                echo '<h3 class="right-title">' . $result['name_of_event'] . '</h3><br>';
                echo '<textarea name="' . $result['name_of_event'] . '">' . $result[$skill.'_description'] . '</textarea>';
            }
        }
    }


    $results = get_data($pdo, $skill);

    output_text_areas($results, $skill, $class);
    */
    ?>

    <!--<script>textboxoutput([1, 2, 3, 4, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20], "timeline");</script>-->