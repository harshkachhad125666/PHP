<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uploade image</title>
</head>
<body>
    <form method="post" enctype="multipart/form-data">
       
        Upload Image: <input type="file" name="image" >
        <input type="submit" value="Upload Image">
    </form>
</body>
</html>


<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $image = $_FILES['image'];
    $imageName = $image['name'];
    $imageTmpName = $image['tmp_name'];
    $imageSize = $image['size'];
    $imageError = $image['error'];

    $dir = __DIR__ . "/uploads/";
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    if ($imageError === 0) {
       move_uploaded_file($imageTmpName, $dir."/".$imageName); 
            echo "Image uploaded successfully: ";
        } else {
            echo "Error uploading image.";
        }
}
?>
    