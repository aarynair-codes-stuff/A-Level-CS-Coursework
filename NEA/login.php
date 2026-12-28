<?php
require_once 'includes/config_session.inc.php';
require_once 'includes/login_view.inc.php';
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
    <b><h1 id="Reg">Login</h1></b>
    
    <form action="includes/login.inc.php" method="post">
            
    <br><br><br><br>

            <div>
                <br>
                <label for="username">Enter your username   </label><input id="username" type="text" name="username" autocomplete="on">
                <br><br><br><br>
                <label for="password">Enter your password   </label><input id="password" type="password" name="password" autocomplete="on">
                <br><br><br>
                <input type="submit" id="Submit">   
            </div>

        </form>

        <?php
        check_login_errors();
        ?>

        <br><br><br><br><br><br>
        <a href="signup.php">Create An Account</a>
        
        <br><br><br><br><br><br>

        <form action="includes/logout.inc.php" method="post">
            <button id="logout">Logout</button>
        </form>

        <br><br><br><br><br><br>

        <?php
        output_username();
        ?>

        
</body>
</html>