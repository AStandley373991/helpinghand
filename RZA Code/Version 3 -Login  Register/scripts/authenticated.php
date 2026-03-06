<?php
    // Checks if a user is logged in
    if(!isset($_COOKIE[session_name()])) { // session_name is PHPSESSID
        echo '{"authenticated":false, "message":"Not logged in please log in", "type":"authentication"}';
    } else {
        session_start();
        if(isset($_SESSION['user_id'], $_SESSION['username']) && $_SESSION['username'] !== '') {
            echo '{"authenticated":true, "user_id":'.$_SESSION['user_id'].', "message":"Welcome back '. $_SESSION['username'].'", "type":"authentication"}';
        } else {
            echo '{"authenticated":false, "message":"Not logged in please log in", "type":"authentication"}';
        }
    }
?>

