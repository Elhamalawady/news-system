
<?php

include("db.php");

$sql="SELECT *

FROM news

WHERE deleted=1";

$result=mysqli_query(

$conn,

$sql

);

while(

$row=mysqli_fetch_assoc(

$result

)

){

echo $row['title'];

echo "<br>";

}

?>
