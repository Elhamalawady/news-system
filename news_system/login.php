
<?php

include("db.php");

if(isset($_POST['login'])){

$email=$_POST['email'];

$password=$_POST['password'];

$sql="SELECT *

FROM users

WHERE email='$email'

AND password='$password'";

$result=mysqli_query(

$conn,

$sql

);

if(mysqli_num_rows($result)>0){

echo "login success";

}

}

?>

<form method="POST">

<input type="email"

name="email">

<br>

<input type="password"

name="password">

<br>

<button name="login">

Login

</button>

</form>