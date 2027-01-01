<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        # We can't read files with $_GET, $_POST or $_REQUEST.
        # Uploaded files are in the super global variable $_FILES.
        # print_r() shows the keys and values in it.

        // print_r($_FILES["myfile"]);            # shows name, type, tmp_name, error and size

        // echo $_FILES["myfile"]["name"];
        // echo $_FILES["myfile"]["type"];
        // echo $_FILES["myfile"]["tmp_name"];
        // echo $_FILES["myfile"]["error"];
        // echo $_FILES["myfile"]["size"];

        # move_uploaded_file() saves the file.
        # It moves the temporary file to a new location.

        // "images/".$_FILES["myfile"]["name"] - saves the file in the images folder
        // with the same file name

        // move_uploaded_file($_FILES["myfile"]["tmp_name"],"images/".$_FILES["myfile"]["name"]);

        # Use if to show a message after the upload
        if (move_uploaded_file($_FILES["myfile"]["tmp_name"],"images/" . $_FILES["myfile"]
        ["name"])){
            echo "Uploaded Successfully";
        } else {
            echo "Failed";
        }
    ?>
</body>
</html>