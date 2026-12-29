<?php
    if(isset($_POST["submit"]) && isset($_FILES["my_image"])){
        include "01-database-connection.php";

        $img_name = $_FILES["my_image"]["name"];
        $img_size = $_FILES["my_image"]["size"];
        $tmp_name = $_FILES["my_image"]["tmp_name"];
        $error = $_FILES["my_image"]["error"];

        if($error === 0){
            if (($_REQUEST["name"] == "") || ($_REQUEST["roll"] == "") || ($_REQUEST["address"] == "")|| ($img_size > 125000)) {
                $em = "Fill all fields and choose an image smaller than 125 KB.";
                header("Location: 02-index.php?error=$em");
                exit;
            } else {
                $img_ex = pathinfo($img_name, PATHINFO_EXTENSION);
                $img_ex_lc = strtolower($img_ex);

                $allowed_exs = array("jpg", "jpeg", "png");

                if (in_array($img_ex_lc,$allowed_exs)) {
                    $new_img_name = uniqid("IMG-", true).'.'.$img_ex_lc;
                    $img_upload_path = 'uploads/'. $new_img_name;
                    move_uploaded_file($tmp_name, $img_upload_path);

                    // Insert into Database
                    $name = $_REQUEST["name"];
                    $roll = $_REQUEST["roll"];
                    $address = $_REQUEST["address"];
                    $stmt = mysqli_prepare($conn, "insert into emp(name,roll,address,image_url) values(?,?,?,?)");
                    mysqli_stmt_bind_param($stmt, "ssss", $name, $roll, $address, $new_img_name);
                    mysqli_stmt_execute($stmt);
                    header("Location: 04-view.php");
                    exit;

                } else {
                    $em = "You can't upload files of this type";
                    header("Location: 02-index.php?error=$em");
                    exit;
                }
            }
        } else {
            $em = "unknown error occurred!";
            header("Location: 02-index.php?error=$em");
            exit;
        }


    } else {
        // header("Location: 02-index.php");
        echo "Error";
    }
?>