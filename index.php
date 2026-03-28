<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php

    // $fp = fopen('datum.txt', 'w');
    // fwrite($fp, 'hi ');
    // fwrite($fp, 'sample file');
    // fclose($fp);
    // echo "<h1> File has been written. <br> </h1>";

    if(isset($_FILES['image'])) {
        $errors = array();
        $file_size = $_FILES['image']['size'];
        $file_name = $_FILES['image']['name'];
        $file_type = $_FILES['image']['type'];
        $file_tmp = $_FILES['image']['tmp_name'];
        $file_ext = strtolower(end(explode('.' , $_FILES['image']['name'])));

        $extensions = array("jpeg","jpg","png");
        if (in_array($file_ext,$extensions) === false){
            $errors[] = "This file extension is not allowed, please choose png or jpeg file.";
        }

        if ($file_size > 2097152) {
            $errors[] = 'File size should be 2MB';
        }

        if(empty($errors) === true) {
            move_uploaded_file($file_tmp,"iamge/" .$file_name);
            echo "File Uploaded secccessfully!";
        }

        else {
            print_r($errors);
        }
    }



    ?>


    <form action="" method="post" enctype="multipart/form-data">
        <input type="file" name="image">
        <input type="submit">
    </form>






</body>

</html>