<?php 


$hostName = "localhost" ;
$userName = "root" ;
$password = "" ;
$dbName = "sms_sys" ;


$conn = mysqli_connect($hostName, $userName, $password, $dbName) or die("Database connection failed!") ;
if($conn){
    echo "Database connection successful!" ;
} else {
    echo "Database connection failed!" ;
}exit();