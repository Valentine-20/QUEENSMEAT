<?php
$servername = "localhost";
$username = "root"; // default WAMP MySQL username
$password = "";     // default WAMP MySQL password is empty
$dbname = "crm_pos"; // replace with your database name

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>