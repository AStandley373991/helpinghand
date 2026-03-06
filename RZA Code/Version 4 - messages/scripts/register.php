<?php

// Allows connection to the database
include "server_connect.php";

// Will log any attempts to create an account
include "log.php";

// Check for any errors
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Sanitize and validate inputs
    $username = htmlspecialchars(trim($_POST['username'], ENT_QUOTES));
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $name = $_POST['name'];
    $date_of_birth = $_POST['date_of_birth'];

    // Insert data into the database
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, name, date_of_birth) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $username, $email, $password, $name, $date_of_birth);

    if ($stmt->execute()) {
        // This is to check if a registered account has been created which will then be logged if so
        log_this("register", null, "{'username':'$username', 'status':'register successful'}", $_SERVER['REMOTE_ADDR']);

    } else {
        // Will echo any errors for debugging
        echo "Error: " . $stmt->error;
    }



    header("Location: ../login.html");
}  catch (Exception $e) { 
    // Will let me know what errors are occuring to be fixed
    echo "Error: " . $e->getMessage();
    echo $password;
}
?>