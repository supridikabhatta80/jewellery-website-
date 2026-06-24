<?php
session_start();
include("db.php");

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)>0){

        $row = mysqli_fetch_assoc($result);

        if($password == $row['password']){

            $_SESSION['user']=$row['name'];
            header("Location:index.php");

        }else{
            echo "<script>alert('Wrong Password');</script>";
        }

    }else{
        echo "<script>alert('User Not Found');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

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
    margin-top:80px;   /* 👈 register जस्तै */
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

p{
    margin-top:15px;
}

</style>

</head>
<body>

<div class="box">

<h2>Login</h2>

<form method="POST">

<input type="email" name="email" placeholder="Enter Email" required>

<input type="password" name="password" placeholder="Enter Password" required>

<button type="submit" name="login">Login</button>

</form>

<p>
Don't have an account?
<a href="register.php">Register</a>
</p>

</div>

</body>
</html>




