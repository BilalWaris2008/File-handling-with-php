<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php

    $fp = fopen('datum.txt', 'w');
    fwrite(
        $fp,
        '
1. What does PHP stand for?
A) Personal Home Page
B) Private Home Page
C) Preprocessor Hypertext Page
D) Programming Home Page

2. Which symbol is used to declare a variable in PHP?
A) #
B) $
C) @
D) &
                 
3. Which function is used to output text in PHP?
A) print()
B) echo()
C) write()
D) display()
                 
4. Which of the following is a correct PHP file extension?
A) .html
B) .js
C) .php
D) .xml

5. PHP code is executed on which side?
A) Client side
B) Server side
C) Browser side
D) None

6. Bootstrap is a ______.
A) Programming language
B) Framework
C) Database
D) Server

7. Which class is used for a container in Bootstrap?
A) .box
B) .wrapper
C) .container
D) .main

8. Bootstrap is mainly used for?
A) Backend development
B) Database handling
C) Responsive design
D) Server management

9. Which class is used to create a button in Bootstrap?
A) .btn
B) .button
C) .click
D) .press

10. Bootstrap uses which grid system?
A) 8-column
B) 10-column
C) 12-column
D) 16-column                 
'
    );;

    fclose($fp);
    echo "File has been written.";









    // if (isset($_FILES['image'])) {
    //     $errors = array();
    //     $file_size = $_FILES['image']['size'];
    //     $file_name = $_FILES['image']['name'];
    //     $file_type = $_FILES['image']['type'];
    //     $file_tmp = $_FILES['image']['tmp_name'];
    //     $file_ext = strtolower(end(explode('.', $_FILES['image']['name'])));

    //     $extensions = array("jpeg", "jpg", "png");
    //     if (in_array($file_ext, $extensions) === false) {
    //         $errors[] = "This file extension is not allowed, please choose png or jpeg file.";
    //     }

    //     if ($file_size > 2097152) {
    //         $errors[] = 'File size should be 2MB';
    //     }

    //     if (empty($errors) === true) {
    //         move_uploaded_file($file_tmp, "iamge/" . $file_name);
    //         echo "File Uploaded secccessfully!";
    //     } else {
    //         print_r($errors);
    //     }
    // }

    // 
    ?>

    <!-- 
    // <form action="" method="post" enctype="multipart/form-data">
    //     <input type="file" name="image">
    //     <input type="submit">
    // </form> -->

</body>

</html>