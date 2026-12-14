<?php

include_once ('connection.php');

if(isset($_POST['update'])){
    $id=$_POST['id'];
    $username=$_POST['username'];
    $password=$_POST['password'];
    $password=password_hash("12345678",PASSWORD_DEFAULT);

    $sql="update users set username=:username,password=:password where id=:id";

    $sqlQuery=$conn ->prepare($sql);
    $sqlQuery->bindParam(':id',$id);
    $sqlQuery->bindParam(':username',$username);//lidh parametrat
    $sqlQuery->bindParam(':password',$password);
    $sqlQuery->execute();
    echo "data save succesfully";
    //query eshte nje kerkes qe ja bojna databases dmth ku mi rujt te dhenat
    //psh :emri ne kolonen 1 
    //get i merr te dhenat set i len pra me i ndryshhu
    // per me dallu nje user me nje tjt kemi ID
    //header e kontrollon edhe nese nuk ploteohet if kushti atehere prap se prap qo ne dashboard the bo exit
}
header('Location:dashboard.php');
exit;
?>