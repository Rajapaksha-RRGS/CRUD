<?php

define('DB_NAME', 'demo');

/* Attempt to connect to MySQL database */
$link = mysqli_connect("localhost", "root", "", DB_NAME);

// Check connection
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
?>
