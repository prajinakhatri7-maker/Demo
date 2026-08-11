<?php
$host='localhost';
$username='root';
$password='';
$dbname='demo';
$conn=mysqli_connect($host,$username,$password,$dbname);
if(!$conn){
    die("database connection failed");
}