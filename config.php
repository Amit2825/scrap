<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "scrap";

$conn = mysqli_connect($dbhost,$dbuser,$dbpass,$dbname);
if( $conn==false) {
    die("connection failed". mysqli_connect_error());
}
?>