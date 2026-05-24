
<?php

include("db.php");

$sql="SELECT *

FROM news

WHERE deleted=0";

$result=mysqli_query(

$conn,

$sql

);

while(

$row=mysqli_fetch_assoc(

$result

)

){

?>

<h3>

<?= $row['title'] ?>

</h3>

<p>

<?= $row['details'] ?>

</p>

<img

src="uploads/

<?= $row['image'] ?>"

width="200">

<br>

<a href=

"delete_news.php?

id=<?= $row['id']?>">

حذف

</a>

|

<a href=

"edit_news.php?

id=<?= $row['id']?>">

تعديل

</a>

<hr>

<?php } ?>
