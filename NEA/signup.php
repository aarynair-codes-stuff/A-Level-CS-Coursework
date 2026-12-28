<?php
    require_once 'includes/config_session.inc.php';
    require_once 'includes/signup_view.inc.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="regstylesheet.css">

</head>
<body>

        <form action="includes/signup.inc.php" method="post">
            <br><br><b><label id="Reg">Sign Up</label></b><br><br><br><br><br>

            <div style="height: 300px;">
            <br>
            <?php
            signup_inputs()
            ?>

            <input type="submit" id="Submit">
        
        
        </div>
        </form>
        <?php
        check_signup_errors();
        ?>
        <br><br><br><br><br><br>
        <a href="login.php">Log in</a>
</body>
</html>