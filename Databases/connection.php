<?php
$servername="root";
$password="";
$host="localhost";
$db_name="ba2b";
$conn = mysqli_connect($host,$servername,$password,$db_name);
if(!$conn){
    echo "faild to connect to database";
} else {
    echo "connected sucessfully";
}
?>
