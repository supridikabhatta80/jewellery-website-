<?php
include("db.php");

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users(name,email,password)\n+            VALUES('$name','$email','$password')";

    $result = mysqli_query($conn,$sql);

    if($result){
        header("Location: login.php");
    }else{
        echo "Register Failed";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<style>

body{
    margin:0;
    padding:0;
    background:#f5f5f5;
    font-family:Arial;
}

.box{
    width:320px;
    background:white;
    padding:30px;
    border-radius:10px;
    margin:auto;
    margin-top:50px;
    text-align:center;
    box-shadow:0px 0px 10px gray;
}

h2{
    color:black;
}

input{
    width:100%;
    padding:12px;
    margin-top:12px;
    border:1px solid gray;
    border-radius:5px;
}

button{
    width:100%;
    padding:12px;
    margin-top:15px;
    background:black;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

a{
    color:black;
    text-decoration:none;
    font-weight:bold;
}

</style>

</head>
<body>

<div class="box">

<h2>Register</h2>

<form method="POST">

<input type="text" name="name" placeholder="Enter Name" required>

<input type="email" name="email" placeholder="Enter Email" required>

<input type="password" name="password" placeholder="Enter Password" required>

<button type="submit" name="register">Register</button>

</form>

<p>
Already have an account?
<a href="login.php">Login</a>
</p>

</div>

</body>
</html>
