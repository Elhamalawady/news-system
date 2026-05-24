
<?php

include("db.php");

$sql="SELECT * FROM categories";

$result=mysqli_query(

$conn,

$sql

);

while(

$row=mysqli_fetch_assoc(

$result

)

){

echo $row['category_name'];

echo "<br>";

}

?>
