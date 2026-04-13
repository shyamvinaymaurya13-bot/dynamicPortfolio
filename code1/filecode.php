<?php
$name=$_POST['name'];
$file_name=$_FILES['file']['name'];
$file_tmp_name=$_FILES['file']['tmp_file'];

$conn=mysqli_connect("localhost","root","","contact_form");
$ins="insert into file(name,file)values('$name','$file_name')";

$query=mysqli_query($conn,$ins);

$path='images/';

if($query){
    move_uploaded_file($file_tmp_name,$path.$file_name);
    echo "<script>alert('File save');window.location.href='file.php';</script>";
}
else{
    echo "File not save";
}

?>