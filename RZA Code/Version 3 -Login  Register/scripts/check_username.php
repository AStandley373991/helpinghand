<?php
// Allows connection to the database
include "server_connect.php";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Gathers username and converts into HTML entities
    $username = htmlentities($_POST["username"], ENT_QUOTES, 'UTF-8');

    // create the question to ask the database
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);

    // send the question and handle the response
    $stmt->execute();

    $result = $stmt->get_result();
    echo $result->num_rows;

} catch (Exception $e) {
    // Used to explain any errors occuring for debugging
    echo "Error: " . $e->getMessage();
    echo $username;
}

?>