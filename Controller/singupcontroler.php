<?php
include "../databases/connection.php"
$sql = "CREATE TABLE IF NOT EXIST user(id  AUTOINCREMENT ,names VARCHAR(50),email VARCHAR(50),dob DATE"
if (mysqli_query($conn,$sql)){
    echo "table created succesfully"
} else{
    echo "table already exist"
}
?>
build login password_get
signup page 
home page(navigation bar)
