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
        <form>
            <!-- Input fields with labels so they can be accessed by the php file and sent to the database-->
            <label for="eventname">Name of event:</label>
            <input type="text" name="eventname" placeholder="Event Name">
            <br><br><br><br>
            <label>Event Description:</label>
            <p>Include a brief description of what the event was about, where <br> the event took place, and the organisation that hosted it.</p>
            <input type="textarea">
            <br><br><br><br>

            <label>Skills Shown:</label>
            <br><br>
            <label>Leadership</label>
            <input type="checkbox">
            <br><br>
            <label>Creativity</label>
            <input type="checkbox">
            <br><br>
            <label>Teamwork</label>
            <input type="checkbox">
            <br><br>
            <label>Initiative</label>
            <input type="checkbox">
            <br><br>
            <label>Problem Solving</label>
            <input type="checkbox">
            <br><br>
            <label>Organisation</label>
            <input type="checkbox">
            <br><br>
            <label>Communication</label>
            <input type="checkbox">
            <br><br>
            <label>Public Speaking</label>
            <input type="checkbox">
            <br><br>
            <label>Perseverance</label>
            <input type="checkbox">
            <br><br>
            <label>Time Management</label>
            <input type="checkbox">
            <br><br>
            <label>Planning and Preparation</label>
            <input type="checkbox">
            <br><br>
            <label>Analytical Skills</label>
            <input type="checkbox">
            <br><br>
            <label>Practical Skills (sketching, DT)</label>
            <input type="checkbox">
            <br><br>
            <label>Academic Skills (numeracy, essay writing)</label>
            <input type="checkbox">
            <br><br>
            <label>Computer Skills (coding, CAD)</label>
            <input type="checkbox">
            <br><br><br><br>

            <label id="tag">Tag:</label>
            <script>radiobuttonoutput(['1', '2', '3', '4'], "tag");</script>
            <br><br><br><br>


            <input type="submit" id="Submit">


        </form>
    </div>
</body>
<footer></footer>
</html>