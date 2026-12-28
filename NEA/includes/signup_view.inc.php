<?php

declare(strict_types=1);

function signup_inputs(){
    if (isset($_SESSION["signup_data"]["username"]) && !isset($_SESSION["error_signup"]["username_taken"])){
        echo '<label>Enter your username   </label>';
        echo '<input type="text" name="username" id="username" value="' . $_SESSION["signup_data"]["username"] . '"><br><br><br>';
        
    } else{
        echo '<label>Enter your username   </label>';
        echo '<input type="text" name="username" id="username"><br><br><br>';

    }

    echo '<label>Enter your password   </label>';
    echo '<input type="password" name="password" id="password"><br><br><br>';
    echo '<label>Confirm your password   </label>';
    echo '<input type="password" name="cpassword" id="cpassword"><br><br><br>';
}

function check_signup_errors(){
    if(isset($_SESSION["error_signup"])){
        $errors = $_SESSION["error_signup"];

        echo "<br>";

        foreach($errors as $error){
            echo '<b><u><p class="form-error">' . $error . '</p></u></b>';
        }

        unset($_SESSION["error_signup"]);
    } else if (isset($_GET["signup"]) && isset($_GET["signup"]) === "success"){
        echo "<br>";
        echo '<p class="form-success"><b><u>Signup success</u></b></p>';

    }
}