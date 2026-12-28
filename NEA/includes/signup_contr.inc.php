<?php

declare(strict_types=1);

function is_input_empty(string $username, string $password, string $cpassword){
    if (empty($username) || empty($password) || empty($cpassword)){
        return true;
    } else {
        return false;
    }
}

function do_passwords_match(string $password, string $cpassword){
    if ($password === $cpassword){
        return true;
    } else {
        return false;
    }
}

function is_username_taken(object $pdo, string $username){
    if (get_username($pdo, $username)){
        return true;
    } else {
        return false;
    }
}

function create_user(object $pdo, string $username, string $password){
    set_user($pdo, $username, $password);
}