<?php
session_start();

function checkAdmin(){

    if(!isset($_SESSION["user_id"])){
        header("Location: /login.php");
        exit();
    }

    if($_SESSION["user_id"] != 1){
        die("Not admin");
    }
}
