<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'includes/config_session.inc.php';

if (!isset($_SESSION['user_id'])) { //Prevents unauthorised access from users who have not logged in legitamately
    header('Location: login.php');
    die();
}

require_once 'includes/dbh.inc.php';
require_once 'includes/skills.inc.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Skills</title>

    <script src="skillstextbox.js"></script>
    
    <link rel="stylesheet" href="skillsstylesheet.css">
</head>

<body>
    <nav>
    <ul> 
    <li><a href="calendar.php">Calendar</a></li>
    <li><a href="skills.php">Skills</a></li>
    <li><a href="timeline.php">Timeline</a></li>
    <li><a href="includes/logout.inc.php">Logout</a></li>
    </ul>
    </nav>
    <br>

    <h1 id="skills">Skills</h1>

  <?php
    /*function get_data(object $pdo, string $skill){
    $query = "SELECT EVENTS.date_of_event, EVENTS.name_of_event, EVENTS.event_description, 
    SKILLS.:skill FROM ((EVENTS INNER JOIN LINK_TABLE ON EVENTS.event_id = LINK_TABLE.event_id) 
    INNER JOIN SKILLS ON LINK_TABLE.skills_id = SKILLS.skills_id);";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":skill", $skill);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result;

    $result = get_data($pdo, );
}*/
    ?>

    <form action="includes/skills_input.inc.php" method="post">
        <table>
            <tr>
                <td><h2 class="left-title-header">Leadership</h2>
                <?php output_skills($pdo, 'leadership', 'left-title', $_SESSION['user_id']); ?>

                <td><p id="description" class="rightp">In your description, show how you:
                    <br>were given a task, or came up with a task, to lead
                    <br>led the task, using your leadership style</p></td>
            </tr>



            <tr>
                <td><p id="description" class="leftp">In your description, show how you:
                    <br>were given a task, or came up with a task, to lead
                    <br>led the task, using your leadership style</p></td>
                <td><h2 class="right-title-header">Creativity</h2>

                <?php output_skills($pdo, 'creativity', 'right-title', $_SESSION['user_id']); ?>

                <script>textboxoutput(['1', '2', '3', '4'], "title2");</script></td>
            </tr>



            <tr>
                <td><h2 class="left-title-header">Teamwork</h2>
                <?php output_skills($pdo, 'teamwork', 'left-title', $_SESSION['user_id']); ?>
                <script>textboxoutput(['1', '2', '3', '4'], "title3");</script></td>

                <td><p id="description" class="rightp">In your description, show how you:
                    <br>were given a task, or came up with a task, to lead
                    <br>led the task, using your leadership style</p></td>
            </tr>
            


            <tr>
                <td><p id="description" class="leftp">In your description, show how you:
                    <br>were given a task, or came up with a task, to lead
                    <br>led the task, using your leadership style</p></td>

                <td><h2 class="right-title-header">Initiative</h2>
                <?php output_skills($pdo, 'initiative', 'right-title', $_SESSION['user_id']); ?>
                <script>textboxoutput(['1', '2', '3', '4'], "title4");</script></td>
            </tr>



            <tr>
                <td><h2 class="left-title-header">Problem Solving</h2>
                <?php output_skills($pdo, 'problem_solving', 'left-title', $_SESSION['user_id']); ?>
                <script>textboxoutput(['1', '2', '3', '4'], "title5");</script></td>

                <td><p id="description" class="rightp">In your description, show how you:
                    <br>were given a task, or came up with a task, to lead
                    <br>led the task, using your leadership style</p></td>
            </tr>



            <tr>
                <td><p id="description" class="leftp">In your description, show how you:
                    <br>were given a task, or came up with a task, to lead
                    <br>led the task, using your leadership style</p></td>

                <td><h2 class="right-title-header">Organisation</h2>
                <?php output_skills($pdo, 'organisation', 'right-title', $_SESSION['user_id']); ?>
                <script>textboxoutput(['1', '2', '3', '4'], "title6");</script></td>
            </tr>



            <tr>
                <td><h2 class="left-title-header">Communication</h2>
                <?php output_skills($pdo, 'communication', 'left-title', $_SESSION['user_id']); ?>
                <script>textboxoutput(['1', '2', '3', '4'], "title7");</script></td>

                <td><p id="description" class="rightp">In your description, show how you:
                    <br>were given a task, or came up with a task, to lead
                    <br>led the task, using your leadership style</p></td>
            </tr>



            <tr>
                <td><p id="description" class="leftp">In your description, show how you:
                    <br>were given a task, or came up with a task, to lead
                    <br>led the task, using your leadership style</p></td>

                <td><h2 class="right-title-header">Public Speaking</h2>
                <?php output_skills($pdo, 'public_speaking', 'right-title', $_SESSION['user_id']); ?>
                <script>textboxoutput(['1', '2', '3', '4'], "title8");</script></td>
            </tr>
            


            <tr>
                <td><h2 class="left-title-header">Perseverance</h2>
                <?php output_skills($pdo, 'perseverance', 'left-title', $_SESSION['user_id']); ?>
                <script>textboxoutput(['1', '2', '3', '4'], "title9");</script></td>

                <td><p id="description" class="rightp">In your description, show how you:
                    <br>were given a task, or came up with a task, to lead
                    <br>led the task, using your leadership style</p></td>
            </tr>
            


            <tr>
                <td><p id="description" class="leftp">In your description, show how you:
                    <br>were given a task, or came up with a task, to lead
                    <br>led the task, using your leadership style</p></td>

                <td><h2 class="right-title-header">Time Management</h2>
                <?php output_skills($pdo, 'time_management', 'right-title', $_SESSION['user_id']); ?>
                <script>textboxoutput(['1', '2', '3', '4'], "title10");</script></td>
            </tr>
            


            <tr>
                <td><h2 class="left-title-header">Planning and Preparation</h2>
                <?php output_skills($pdo, 'planning_and_preparation', 'left-title', $_SESSION['user_id']); ?>
                <script>textboxoutput(['1', '2', '3', '4'], "title11");</script></td>

                <td><p id="description" class="rightp">In your description, show how you:
                    <br>were given a task, or came up with a task, to lead
                    <br>led the task, using your leadership style</p></td>
            </tr>
            


            <tr>
                <td><p id="description" class="leftp">In your description, show how you:
                    <br>were given a task, or came up with a task, to lead
                    <br>led the task, using your leadership style</p></td>

                <td><h2 class="right-title-header">Analytical Skills</h2>
                <?php output_skills($pdo, 'analytical_skills', 'right-title', $_SESSION['user_id']); ?>
                <script>textboxoutput(['1', '2', '3', '4'], "title12");</script></td>
            </tr>
            


            <tr>
                <td><h2 class="left-title-header">Practical skills</h2>
                <?php output_skills($pdo, 'practical_skills', 'left-title', $_SESSION['user_id']); ?>
                <script>textboxoutput(['1', '2', '3', '4'], "title13");</script></td>

                <td><p id="description" class="rightp">In your description, show how you:
                    <br>were given a task, or came up with a task, to lead
                    <br>led the task, using your leadership style</p></td>
            </tr>
            


            <tr>
                <td><p id="description" class="leftp">In your description, show how you:
                    <br>were given a task, or came up with a task, to lead
                    <br>led the task, using your leadership style</p></td>

                <td><h2 class="right-title-header">Academic Skills</h2>
                <?php output_skills($pdo, 'academic_skills', 'right-title', $_SESSION['user_id']); ?>
                <script>textboxoutput(['1', '2', '3', '4'], "title14");</script></td>
            </tr>
            


            <tr>
                <td><h2 class="left-title-header">Computer Skills</h2>
                <?php output_skills($pdo, 'computing_skills', 'left-title', $_SESSION['user_id']); ?>
                <script>textboxoutput(['1', '2', '3', '4'], "title15");</script></td>

                <td><p id="description" class="rightp">In your description, show how you:
                    <br>were given a task, or came up with a task, to lead
                    <br>led the task, using your leadership style</p></td>
            </tr>
        </table>

        <input type="submit" id="submit">
    </form>
</body>
</html>