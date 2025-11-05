<?php

// $dbhost = 'localhost';
// $dbuser = 'root';
// $dbpass = '';
$dbhost = 'localhost';
$dbuser = 'aquaspla_brainpowerUser';//'u344493329_booking';//'aquaspla_brainpoweruser';
// $dbpass = 'hEYQEP7v3Dzv4rc';
// $dbpass = 'Booking!1234';
$dbpass = '&#?JSp8LLHpg';
$conn = mysqli_connect($dbhost, $dbuser, $dbpass);
if(! $conn ){
    die('Could not connect: ' . mysqli_error());
 }
 
//  mysqli_select_db($conn, 'u344493329_booking');
  mysqli_select_db($conn, 'aquaspla_brainpowerDB');

?>