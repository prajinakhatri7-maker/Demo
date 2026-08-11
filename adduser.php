<?php
session_start();
require_once 'connect.php';
if(!empty($_POST)){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=md5($_POST['password']);
    $created_at= date('Y-m-d H:i:s');
    $updated_at=date('Y-m-d H:i:s');
    $gender=$_POST['gender'];
    $query="INSERT INTO users(name,email,password,gender,created_at,updated_at)
    VALUES('$name','$email','$password','$gender','$created_at','$updated_at')";
    $result=mysqli_query($conn,$query);
    if($result){
        $_SESSION['seccess']= "Account created sucessfully";
    header("location: register.php");
    }
    else{
        $_SESSION['error']="Account not created";
    header("location: register.php");
    }
}else{
    header("location: register.php");
}
    
    