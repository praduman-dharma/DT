<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        # Upload an Image on the Same Page
        # The form needs method="post" and enctype="multipart/form-data".
        # PHP first saves the file in a temporary place (tmp_name),
        # then move_uploaded_file() moves it to the images folder.

        if(isset($_REQUEST["submit"])){
            $name = basename($_FILES["myfile"]["name"]);     // only the file name, without any folder
            if(move_uploaded_file($_FILES["myfile"]["tmp_name"],"images/".$name)){
                echo "<h1>File uploaded successfully</h1>";
                // rawurlencode() makes names with spaces or special characters work in the URL
                echo '<img src="images/' . rawurlencode($name) . '" alt="photo" height="100px">';
            } else{
                echo "Failed";
            }
        }
    ?>
    <form action="" method="post" enctype="multipart/form-data">
            <input type="file" name="myfile"><br><br>
            <input type="submit" value="Submit" name="submit"><br>
    </form>
</body>
</html>
    