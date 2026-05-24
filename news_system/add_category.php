
<?php

include("db.php");

if(isset($_POST['save'])){

$name=$_POST['name'];

$sql="INSERT INTO categories(

category_name

)

VALUES(

'$name'

)";

mysqli_query(

$conn,

$sql

);

}

?>

<form method="POST">

<input type="text"

name="name">

<button name="save">

Add

</button>

</form>