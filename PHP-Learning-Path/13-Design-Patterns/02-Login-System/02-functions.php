<?php
    // Shared functions for the login system. Always load this file with require_once.

    // ---------- Access control ----------

    // Call this at the top of a page, before any HTML.
    // Example: requireRole('admin');  or  requireRole('user', 'manager', 'admin');
    function requireRole(...$roles){
        if(session_status() === PHP_SESSION_NONE){
            session_start();
        }
        if(!isset($_SESSION['role']) || !in_array($_SESSION['role'], $roles, true)){
            redirect("04-index.php");
        }
    }

    // exit is important: without it the rest of the page still runs after header().
    function redirect($page, $error = ""){
        if($error !== ""){
            $page .= "?error=" . urlencode($error);
        }
        header("Location: $page");
        exit;
    }

    // ---------- Helpers ----------

    // Checks the uploaded image and saves it in uploads/.
    // Returns the new file name, or goes back to $errorPage with a message.
    function saveImage($errorPage){
        if($_FILES["my_image"]["error"] !== 0){
            redirect($errorPage, "Please select an image");
        }
        if($_FILES["my_image"]["size"] > 925000){
            redirect($errorPage, "Sorry, your file is too large.");
        }

        $img_ex_lc = strtolower(pathinfo($_FILES["my_image"]["name"], PATHINFO_EXTENSION));
        $allowed_exs = array("jpg", "jpeg", "png");

        // Check the extension and also that the file really is an image.
        // @ hides the notice PHP prints when the file is not an image.
        if(!in_array($img_ex_lc, $allowed_exs) || @getimagesize($_FILES["my_image"]["tmp_name"]) === false){
            redirect($errorPage, "You can't upload files of this type");
        }

        $new_img_name = uniqid("IMG-", true) . '.' . $img_ex_lc;
        if(!move_uploaded_file($_FILES["my_image"]["tmp_name"], 'uploads/' . $new_img_name)){
            redirect($errorPage, "Image not saved. Check that uploads/ is writable.");
        }
        return $new_img_name;
    }

    function deleteImage($image_url){
        if($image_url && is_file("uploads/" . $image_url)){
            unlink("uploads/" . $image_url);
        }
    }

    function findUser($conn, $id){
        $stmt = mysqli_prepare($conn, "SELECT * FROM `form` WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    }

    // ---------- Create ----------

    function createUser($errorPage, $successPage){
        if(!isset($_POST["submit"]) || !isset($_FILES["my_image"])){
            redirect($errorPage);
        }
        include "01-database-connection.php";

        $name = $_POST["name"] ?? "";
        $email = $_POST["email"] ?? "";
        $gender = $_POST["gender"] ?? "";
        $country = $_POST["country"] ?? "";
        $pass = $_POST["pass"] ?? "";

        // The role is set here and not read from the form.
        // Otherwise anyone could change the form and register as admin.
        $role = "user";

        if(empty($name) || empty($email) || empty($gender) || empty($country) || empty($pass)){
            redirect($errorPage, "Please fill all fields");
        }

        $new_img_name = saveImage($errorPage);

        // Never store the real password, only its hash.
        // 04-index.php checks it with password_verify().
        $hash = password_hash($pass, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($conn, "INSERT INTO `form`(name,email,gender,image_url,country,pass,role) VALUES (?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "sssssss", $name, $email, $gender, $new_img_name, $country, $hash, $role);
        mysqli_stmt_execute($stmt);
        redirect($successPage);
    }

    // Admin creates an account
    function upload(){
        createUser("03-create-account.php", "08-admin.php");
    }

    // Visitor creates an own account
    function userInsert(){
        createUser("06-new-account.php", "04-index.php");
    }

    // ---------- Delete ----------

    function delete(){
        if(isset($_POST["delete"])){
            include "01-database-connection.php";
            $row = findUser($conn, $_POST['id']);

            $stmt = mysqli_prepare($conn, "DELETE FROM `form` WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $_POST['id']);
            if(mysqli_stmt_execute($stmt)){
                if($row){
                    deleteImage($row['image_url']);
                }
            } else {
                echo "Unable to Delete";
            }
        }
    }

    // ---------- Update ----------

    function updateUser($listPage, $canEditAdmin){
        if(isset($_POST["update"]) && isset($_FILES["my_image"])){
            include "01-database-connection.php";

            $old = findUser($conn, $_POST['id']);
            if(!$old || ($old['role'] === 'admin' && !$canEditAdmin)){
                redirect($listPage, "You can't edit this account");
            }

            $name = $_POST["name"] ?? "";
            $email = $_POST["email"] ?? "";
            $gender = $_POST["gender"] ?? "";
            $country = $_POST["country"] ?? "";

            if(empty($name) || empty($email)){
                redirect($listPage, "Please fill all fields");
            }

            // Save the new image first. The old one is deleted only after the update worked.
            $new_img_name = saveImage($listPage);

            $stmt = mysqli_prepare($conn, "UPDATE `form` SET name = ?, email = ?, gender = ?, country = ?, image_url = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "sssssi", $name, $email, $gender, $country, $new_img_name, $_POST['id']);
            if(mysqli_stmt_execute($stmt)){
                deleteImage($old['image_url']);
            }
            redirect($listPage);
        }
    }

    function Edit(){
        updateUser("08-admin.php", true);
    }

    function ManagerEdit(){
        updateUser("09-manager.php", false);
    }
?>
