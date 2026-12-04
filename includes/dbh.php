<?php

/*
The following are server and database details.
By default, Database Username is 'root'.
Password is empty on windows
*/

$serverName = "localhost";
$dbName = "dbproject";
$dbUsername = "root";
$dbPassword = "root";

$conn = mysqli_connect($serverName, $dbUsername, $dbPassword, $dbName);

if(!$conn){
    die("Connection failed".mysqli_connect_error());
}

?>