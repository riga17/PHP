<?php

include_once ('connection.php');

if(isset($_POST['submit'])){
    $username=$_POST['username'];
    $password=$_POST['password'];
    $password=password_hash("12345678",PASSWORD_DEFAULT);

    $sql="insert into users (username,password)
    values(:username,:password)";

    $sqlQuery=$conn ->prepare($sql);
    $sqlQuery->bindParam(':username',$username);//lidh parametrat
    $sqlQuery->bindParam(':password',$password);
    $sqlQuery->execute();
    echo "data save succesfully";
    //query eshte nje kerkes qe ja bojna databases dmth ku mi rujt te dhenat
    //psh :emri ne kolonen 1 
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form method="post" action="indeks.php">

    <label for="username">Username:</label>
    <input type="text" id="username" name="username">
    <label for="password">Password:</label>
    <input type="password" id="password" name="password">
    <input type="submit" name="submit" value="submit"> 
</form>
<a href="dashboard.php">Dashboard</a>
</body>
</html>
<!--get i merr te dhenat dhe i shfaq ne url-->
<!--post i merr te dhenat po nuk i shfaq ne url, kjo me shume perdoret 
per tema me sensitive si password-->