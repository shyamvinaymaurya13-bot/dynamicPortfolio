<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show File</title>
</head>

<body>
    <h1>File Details</h1>
    <table border="1" cellspacing="0" cellpadding="10">
        <thead>
            <th>Id</th>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th colspan="2">Action</th>
        </thead>

        <tbody>
            <?php
            $conn = mysqli_connect("localhost", "root", "", "practice");
            $sel = "select * from tbl";
            $query = mysqli_query($conn, $sel);
            $sr = 1;
            while ($data = mysqli_fetch_assoc($query)) {
            ?>
                <tr>
                    <td><?php echo $sr++; ?></td>
                    <td><?php echo $data['name']; ?></td>
                    <td><?php echo $data['email']; ?></td>
                    <td><?php echo $data['message']; ?></td>
                    <td><a href="edit.php?id=<?php echo $data['id']; ?>"><button>Edit</button></a></td>
                    <td><a href="delete.php?id=<?php echo $data['id']; ?>"><button>Delete</button></a></td>
                </tr>
            <?php
            }
            ?>
        </tbody>

    </table>
</body>

</html>