<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Page</title>
</head>
<body>
    <h1>File Page</h1>
    <form action="filecode.php" method="POST" enctype="multipart/form-data">
        Name: <input type="text" placeholder="Enter the name" name="name" required><br><br>
        File: <input type="file" name="file" required><br><br>
        <button>Save</button>
    </form>   
</body>
</html>