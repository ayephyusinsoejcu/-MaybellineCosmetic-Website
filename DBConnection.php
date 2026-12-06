<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "maybellinenw_db";
try {
    $db = new PDO("mysql:host=$servername;dbname=$dbname",$username,$password);
   // echo "<script type='text/javascript'>alert('Connection successful')</script>";
}
catch (PDOException $e){
    $e-> getMessage();
    echo $e;
}
?>