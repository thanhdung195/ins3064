<?php
session_start();
header("location:login.php");
/* connect to database check user*/
$con=mysqli_connect('localhost','root');
mysqli_select_db($con,'login_demo');

/* create variables to store data */
$name =$_POST['user'];
$pass =$_POST['password'];
$email =$_POST['email'];
$nationality =$_POST['nationality'];
$mssv =$_POST['mssv'];
/* select data from DB */
$s="select * from userReg where name='$name'";


/* result variable to store data */
$result = mysqli_query($con,$s);

/* check for duplicate names and count records */
$num =mysqli_num_rows($result);
if($num==1){
    echo "Username Exists";
}else{
    $reg ="insert into userReg(name,password,email,nationality,mssv) values ('$name','$pass','$email','$nationality','mssv')";
    mysqli_query($con,$reg);
    echo "registration successful";
}
