<!DOCTYPE html>
<html>
<head>
    <title>Simple Login Page</title>
</head>
<body>

<h2>Login Form</h2>

<form method="POST" action="login.php">

    Name:<br>
    <input type="text" name="name" required><br><br>

    Email:<br>
    <input type="email" name="email" required><br><br>

    Class:<br>
    <input type="text" name="class" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

   <input type="submit" name="submit" value="Submit">

</form>

<?php

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $class = $_POST['class'];
    $password = $_POST['password'];

    echo "<h3>Data Received</h3>";
    echo "Name: " . $name . "<br>";
    echo "Email: " . $email . "<br>";
    echo "Class: " . $class . "<br>";
    echo "Password: " . $password . "<br>";
}

?>

</body>
</html>