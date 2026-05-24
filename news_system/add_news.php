
<?php

include("db.php");

if(isset($_POST['save'])){

$title = $_POST['title'];

$category = $_POST['category'];

$details = $_POST['details'];

$image = $_FILES['image']['name'];

$tmp = $_FILES['image']['tmp_name'];

move_uploaded_file(

$tmp,

"uploads/".$image

);

$sql = "INSERT INTO news(

title,

category_id,

details,

image

)

VALUES(

'$title',

'$category',

'$details',

'$image'

)";

mysqli_query(

$conn,

$sql

);

}

?>

<form method="POST"

enctype="multipart/form-data">

عنوان الخبر

<br>

<input type="text"

name="title">

<br><br>

الفئة

<br>

<select name="category">

<?php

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

?>

<option

value="<?= $row['id'] ?>">

<?= $row['category_name'] ?>

</option>

<?php } ?>

</select>

<br><br>

تفاصيل الخبر

<br>

<textarea

name="details">

</textarea>

<br><br>

الصورة

<br>

<input type="file"

name="image">

<br><br>

<button name="save">

حفظ

</button>

</form>
