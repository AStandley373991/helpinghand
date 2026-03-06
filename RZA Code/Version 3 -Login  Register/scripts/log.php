<?php
function log_this($event_type, $user_id, $event, $IPaddress) {
    include "server_connect.php";
    $IPaddress = $_SERVER['REMOTE_ADDR'];

    try {
        

        // create the question to ask the database
        $sql = "INSERT INTO event_log (event_type, user_id, event, IPaddress) VALUES (?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("siss", $event_type, $user_id, $event, $IPaddress);

        // send the question and handle the response
        $stmt->execute();
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        error_reporting(E_ALL);

        //header("Location: ../);
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}