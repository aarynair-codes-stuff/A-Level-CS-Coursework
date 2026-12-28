<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'includes/config_session.inc.php';

if (!isset($_SESSION['user_id'])) { //Prevents unauthorised access from users who have not logged in legitamately
    header('Location: login.php');
    die();
}

require_once 'includes/dbh.inc.php';
require_once 'includes/timeline.inc.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Timeline</title>
    <link rel="stylesheet" href="timelinestylesheet.css">
    <script src="timelinetextbox.js"></script>
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.3/jspdf.min.js"></script>
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
    <script>
        function CreatePDFfromHTML() {
            var HTML_Width = $(".html-content").width();
            var HTML_Height = $(".html-content").height();
            var top_left_margin = 15;
            var PDF_Width = HTML_Width + (top_left_margin * 2);
            var PDF_Height = (PDF_Width * 1.5) + (top_left_margin * 2);
            var canvas_image_width = HTML_Width;
            var canvas_image_height = HTML_Height;

            var totalPDFPages = Math.ceil(HTML_Height / PDF_Height) - 1;

            html2canvas($(".html-content")[0]).then(function (canvas) {
                var imgData = canvas.toDataURL("image/jpeg", 1.0);
                var pdf = new jsPDF('p', 'pt', [PDF_Width, PDF_Height]);
                pdf.addImage(imgData, 'JPG', top_left_margin, top_left_margin, canvas_image_width, canvas_image_height);
                for (var i = 1; i <= totalPDFPages; i++) { 
                    pdf.addPage(PDF_Width, PDF_Height);
                    pdf.addImage(imgData, 'JPG', top_left_margin, -(PDF_Height*i)+(top_left_margin*4),canvas_image_width,canvas_image_height);
                }
                pdf.save("Timeline.pdf");
                //$(".html-content").hide();
            });
        }
    </script>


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
    
    <h1 id="title">Timeline</h1>
    
    <form action="includes/timeline_input.inc.php" method="post">
        <div id="timeline" class="html-content">
            <br><br>
        <?php
        output_events($pdo, $_SESSION['user_id']);
        ?>
        </div>
        <div class="button-container">
        <input type="submit" id="submit" value="Submit">
        <button id="download" type="button" onclick="CreatePDFfromHTML()">Save as PDF</button>
        </div>
        </form>

    
</body>
</html>