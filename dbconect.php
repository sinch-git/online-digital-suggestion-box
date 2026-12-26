<?php

$host="localhost";
$user="root";
$pwd="";
$dbname="user";

$con=new mysqli($host,$user,$pwd,$dbname)
if($con->connect_error){
  die("Error in DB connection".$con->connect_error);
}
echo"Connected successfully"

if(isset($_POST["submit"])){
  $id="";
    $username="";
  $password="";
  $email="";

  $id=$_POST["id"];
  $username=$_POST["username"];
  $password=$_POST["password"];
  $email=$_POST["email"];

  $sql="INSERT INTO user (id,username,password,email) VALUES('$id','$username','$password','$email');
  mysqli_query($con,$sql);

  if(mysqli_error($con)){
  echo"Error".sqli_error($con);
}
  




?>