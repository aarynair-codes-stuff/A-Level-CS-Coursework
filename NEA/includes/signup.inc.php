<?php

if($_SERVER["REQUEST_METHOD"] === "POST"){

    $username = $_POST["username"];
    $password = $_POST["password"];
    $cpassword = $_POST["cpassword"];

    try{

    require_once 'dbh.inc.php';
    require_once 'signup_model.inc.php';
    require_once 'signup_contr.inc.php';

    //Error Handlers
    $errors = [];

    if (is_input_empty($username, $password, $cpassword)){
        $errors["empty_input"] = "Fill in all fields";
    }
    if (!do_passwords_match($password, $cpassword)){
        $errors["invalid_password"] = "Passwords do not match";
    }
    if (is_username_taken($pdo, $username)){
        $errors["username_taken"] = "Username already taken";
    }

    require_once 'config_session.inc.php';

    if($errors){
        $_SESSION["error_signup"] = $errors;

        $signupData = [
            "username" => $username
        ];
        $_SESSION["signup_data"] = $signupData;


        header("Location: ../signup.php");
        die();
    }

    create_user($pdo, $username, $password);

    header("Location: ../signup.php?signup=success");

    $pdo = null;
    $stmt = null;

    die();
    } catch (PDOException $e) {
    die("Query failed: " . $e->getMessage());
}

}else {
    header("Location: ../signup.php");
    die();
}