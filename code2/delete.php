<?php
$id = $_REQUEST['id'];
$conn = mysqli_connect("localhost", "root", "", "practice");
$del = "delete from tbl where id='$id'";
$query =  mysqli_query($conn, $del);

if ($query) {
    echo "<script>alert('Data deleted successfully');window.location.href='show.php';</script>";
}
else
    {
        echo "Data not deleted";
    }
