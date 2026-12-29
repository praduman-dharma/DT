<?php
    require_once("02-functions.php");
    requireRole('admin');

    // Normal way (without a function). upload() in 02-functions.php does the same with more checks.
    /*
    if(isset($_REQUEST["submit"]) && isset($_FILES["my_image"])){
        include "01-database-connection.php";

        $name = $_REQUEST["name"];
        $email = $_REQUEST["email"];
        $gender = $_REQUEST["gender"];
        $country = $_REQUEST["country"];
        $pass = password_hash($_REQUEST["pass"], PASSWORD_DEFAULT);
        $role = "user";


        $img_name = $_FILES["my_image"]["name"];
        $img_size = $_FILES["my_image"]["size"];
        $tmp_name = $_FILES["my_image"]["tmp_name"];
        $error = $_FILES["my_image"]["error"];

        if($error === 0){
            if ((empty($name)) || (empty($email)) || (empty($gender))|| (empty($country)) ||
            (empty($pass)) || ($img_size > 925000)) {
                $em = "Sorry, your file is too large.";
                header("Location: 03-create-account.php?error=$em");
            } else {
                $img_ex = pathinfo($img_name, PATHINFO_EXTENSION);
                $img_ex_lc = strtolower($img_ex);

                $allowed_exs = array("jpg", "jpeg", "png");

                if (in_array($img_ex_lc,$allowed_exs)) {
                    $new_img_name = uniqid("IMG-", true).'.'.$img_ex_lc;
                    $img_upload_path = 'uploads/'. $new_img_name;
                    move_uploaded_file($tmp_name, $img_upload_path);

                    // Insert into Database
                    $stmt = mysqli_prepare($conn, "INSERT INTO `form`(name,email,gender,image_url,country,pass,role) values(?,?,?,?,?,?,?)");
                    mysqli_stmt_bind_param($stmt, "sssssss", $name, $email, $gender, $new_img_name, $country, $pass, $role);
                    mysqli_stmt_execute($stmt);
                    echo "Uploaded Successfuly";
                    header("Location: 08-admin.php");

                } else {
                    $em = "You can't upload files of this type";
                    header("Location: 03-create-account.php?error=$em");
                }
            }
        } else {
            $em = "unknown error occurred!";
            header("Location: 03-create-account.php?error=$em");
        }


    } else {
        header("Location: 04-index.php");
        echo "Error";
    }

    */

    // insert using function

    upload();
?>