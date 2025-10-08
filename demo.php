<!DOCTYPE html>
<html>
<head>
    <title>Simple File Upload</title>
</head>
<body>

<h2> Upload A Files</h2>

<form action="" method="post" enctype="multipart/form-data">
    <input type="file" name="myfile">
    <input type="submit" value="Upload">
</form>
<?php
if (isset($_post['submit'])) {
    $file            = $_FILES['myfile'];
    $file_name       = $_Files['name'];
    $file_type       = explode(".",$file_name);
    $img_extension   = end($file_type);
    $new_image_name  =time().'.'.$img_extension;
    $tmp_name        =$file['tmp_name'];

    $upload_path='upload/' . $new_image_name;

    if  ( move_uploaded_file($tmp_name,$upload_path)){
        echo"image upload successfully:" .$new_image_name;

    }
    if ($file_size > 5242880) { // 5MB
        $errors[] = "File size must be less than 5 MB.";
    }
   
    else{
        echo"failed to upload image.";
    }
}
?>

</body>
</html>