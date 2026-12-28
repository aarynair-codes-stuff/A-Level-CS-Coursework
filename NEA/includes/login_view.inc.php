<?php

declare(strict_types=1);

function output_username(){
    if(isset($_SESSION["user_id"])){
        echo "<p class='login-info'>Hello " . $_SESSION['user_username'] . "!</p>";
    }else{
        echo "<p class='login-info'>You are not logged in</p>";
    }
}

function check_login_errors(){
    if(isset($_SESSION["error_login"])){
        $errors = $_SESSION["error_login"];

        echo "<br>";

        foreach($errors as $error){
            echo '<p class="form-error">' . $error . '</p>';
        }

        unset($_SESSION["error_login"]);

    }
    else if(isset($_GET['login']) && $_GET['login'] === "success"){
        echo '<br>';
        echo '<p class="form-success"><b><u>Login success</u></b></p>';
    }
}