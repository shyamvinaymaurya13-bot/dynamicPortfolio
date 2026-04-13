<?php
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $conn = mysqli_connect("localhost", "root", "", "practice");
    $ins = "insert into tbl(name,email,message)values('$name','$email','$message')";

    $query  = mysqli_query($conn, $ins);
    if ($query) {
        echo "<script>alert('Data inserted successfully');window.location.href='form.php';</script>";
    } else {
        echo "Data not inserted";
    }
} else {
    header("location:form.php");
}
