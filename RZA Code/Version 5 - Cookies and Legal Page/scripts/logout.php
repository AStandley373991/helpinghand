<?php
isset($_POST['logout_button']); {
    session_destroy(); // Stops the current session

    //clear cookies
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 86000, '/');
    }
};

// Sends the user back to the login page 
header("Location: ../login.html");
?>