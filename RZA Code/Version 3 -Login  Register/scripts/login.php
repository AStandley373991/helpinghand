<?php 
// Allows connection to the database
include "server_connect.php";

// Will log any attempts to login to an account
include "log.php";

// Gather user inputs
$username = htmlentities($_POST['username'], ENT_QUOTES, "UTF-8");
$password = $_POST['password'];

try {
    // Create the question to ask the database
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);

    // Send the question and handle the response
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($result->num_rows == 1) {
        // check the password if there is a user with that username
        $password_hash = $user['password'];

        if (!password_verify($password, $password_hash)) {
            // Will send a JSON string to be used for messages if a user did not put in a correct password
            echo '{"authenticated":false, "message":"Invalid username or password", "type":"authentication"}';
            
            log_this("auth", null, "{'username':'$username', 'status':'login failed'}", $_SERVER['REMOTE_ADDR']);

            exit();

        } else {
            session_start();
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            echo '{"authenticated":true, "message":"Welcome back", "type":"authentication", "redirect":"home.html"}';
            log_this("auth", $_SESSION['user_id'], "{'username':'$username', 'status':'login successful'}", $_SERVER['REMOTE_ADDR']);


        }
    } else {
        // Will send a JSON string to be used for messages if a user entered a username that doesn't exist
        echo '{"authenticated":false, "message":"Invalid username or password", "type":"authentication"}';
        log_this("auth", null, "{'username':'$username', 'status':'login failed'}", $_SERVER['REMOTE_ADDR']);
        exit();
        
}
}   catch (Exception $e) { 
    // Will let me know what errors are occuring to be fixed
    echo "Error: " . $e->getMessage();
}


// Closes connection to the server
$stmt->close();
$conn->close();

?>