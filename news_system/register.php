

 <form method="POST">

<input type="text"

name="name"

placeholder="name">

<br>

<input type="email"

name="email"

placeholder="email">

<br>

<input type="password"

name="password"

placeholder="password">

<br>

<button>

Register

</button>

</form>
<?php

include("db.php");

if(isset($_POST['save'])){

$name=$_POST['name'];

$email=$_POST['email'];

$password=$_POST['password'];

$sql="INSERT INTO users(

name,

email,

password

)

VALUES(

'$name',

'$email',

'$password'

)";

mysqli_query($conn,$sql);

}

?>

<form method="POST">

<input type="text"

name="name">

<br>

<input type="email"

name="email">

<br>

<input type="password"

name="password">

<br>

<button name="save">

Register

</button>

</form>