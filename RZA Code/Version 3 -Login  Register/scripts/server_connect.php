<?php

$servername = "localhost";
$serverUsername = "373991";

    // Define a static variable to hold the connection
static $conn;

    // Try to establish the connection only if it hasn't been established yet
if(!isset($conn)) {
            // Load the configuration file as an array
            // current directory is scripts/, so go up four levels to reach config.ini
            // config file is outside web root for security

    $config = parse_ini_file('../../../../config.ini');

    $serverPassword = $config[$serverUsername];
    $conn = mysqli_connect($servername, $serverUsername, $serverPassword, $serverUsername);

}

    // If connection failed, handle the error
if($conn === false) {
        // Handle error - notify administrator, log to a file, show an error screen, etc.
    die("Connection failed". mysqli_connect_error());
}

//echo "Connected successfully";
?>