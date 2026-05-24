
<?php

include("db.php");

$id=$_GET['id'];

$sql="SELECT *

FROM news

WHERE id=$id";

$result=mysqli_query(

$conn,

$sql);

$row=mysqli_fetch_assoc(

$result

);

if(

isset($_POST['update'])

){

$title=$_POST['title'];

$details=$_POST['details'];

$update="UPDATE news

SET

title='$title',

details='$details'

WHERE id=$id";

mysqli_query(

$conn,

$update

);

header(

"location:show_news.php"

);

}

?>

<form method="POST">

<input

type="text"

name="title"

value=

"<?= $row['title']?>">

<br>

<textarea

name="details">

<?= $row['details']?>

</textarea>

<br>

<button

name="update">

Update

</button>

</form>