<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input</title>
    <script src="tagradiobutton.js"></script>
    <link rel="stylesheet" href="inputformstylesheet.css">


</head>
<body>
    <b><p id="title">
        <?php 
        $title = htmlspecialchars($_GET["date"]);
        echo $title;
        ?>
    </p></b>
    <div id="div1"> <!-- Creating a div element to style the background according to the design (white background colour and rounded edges) -->
        <form action="includes/inputformhandler.inc.php?date=<?php echo htmlspecialchars($_GET["date"]);?>" method="post">
            <!-- Input fields with labels so they can be accessed by the php file and sent to the database-->
            <u><label for="eventname">Name of event:</label></u>
            <input type="text" name="eventname" id="eventname" placeholder="Event Name">
            <br><br><br>
            <u><p>Event Description:</p></u>
            <label for="event_description" id="desc">Include a brief description of what the event was about, where <br> the event took place, and the organisation that hosted it.</label><br>
            <textarea name="event_description" id="event_description"></textarea>
            <br><br><br>

            <u><label>Skills Shown:</label></u>
            <br><br>
            <label for="leadership">Leadership</label>
            <input type="checkbox" id="leadership" name="leadership" value="1" placeholder="1">
            <br><br>
            <label for="creativity">Creativity</label>
            <input type="checkbox" id="creativity" name="creativity" value="1">
            <br><br>
            <label for="teamwork">Teamwork</label>
            <input type="checkbox" id="teamwork" name="teamwork" value="1">
            <br><br>
            <label for="initiative">Initiative</label>
            <input type="checkbox" id="initiative" name="initiative" value="1">
            <br><br>
            <label for="problem_solving">Problem Solving</label>
            <input type="checkbox" id="problem_solving" name="problem_solving" value="1">
            <br><br>
            <label for="organisation">Organisation</label>
            <input type="checkbox" id="organisation" name="organisation" value="1">
            <br><br>
            <label for="communication">Communication</label>
            <input type="checkbox" id="communication" name="communication" value="1">
            <br><br>
            <label for="public_speaking">Public Speaking</label>
            <input type="checkbox" id="public_speaking" name="public_speaking" value="1">
            <br><br>
            <label for="perseverance">Perseverance</label>
            <input type="checkbox" id="perseverance" name="perseverance" value="1">
            <br><br>
            <label for="time_management">Time Management</label>
            <input type="checkbox" id="time_management" name="time_management" value="1">
            <br><br>
            <label for="planning_and_preparation">Planning and Preparation</label>
            <input type="checkbox" id="planning_and_preparation" name="planning_and_preparation" value="1">
            <br><br>
            <label for="analytical_skills">Analytical Skills</label>
            <input type="checkbox" id="analytical_skills" name="analytical_skills" value="1">
            <br><br>
            <label for="practical_skills">Practical Skills (sketching, DT)</label>
            <input type="checkbox" id="practical_skills" name="practical_skills" value="1">
            <br><br>
            <label for="academic_skills">Academic Skills (numeracy, essay writing)</label>
            <input type="checkbox" id="academic_skills" name="academic_skills" value="1">
            <br><br>
            <label for="computing_skills">Computer Skills (coding, CAD)</label>
            <input type="checkbox" id="computing_skills" name="computing_skills" value="1">
            <br><br><br><br>

            <u><label id="tag">Tag:</label></u>
            <script>radiobuttonoutput(['1', '2', '3', '4'], "tag");</script>
            <br><br><br><br>


            <input type="submit" id="Submit">


        </form>
    </div>
</body>
<footer></footer>
</html>