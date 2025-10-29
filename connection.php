<?php
session_start();
$con=mysqli_connect('localhost','root','','rng');
if(!$con){
    die('Connection Error - '. $mysqli_connect_error());
}
?>