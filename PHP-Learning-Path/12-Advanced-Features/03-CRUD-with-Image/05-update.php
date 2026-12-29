<?php
    if(isset($_POST["update"]) && isset($_FILES["my_image"])){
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

                    // Update into Database
                    $name = $_REQUEST["name"];
                    $roll = $_REQUEST["roll"];
                    $address = $_REQUEST["address"];
                    $stmt = mysqli_prepare($conn, "update emp set name = ?, roll = ?, address = ?, image_url = ? where id = ?");
                    mysqli_stmt_bind_param($stmt, "ssssi", $name, $roll, $address, $new_img_name, $_REQUEST['id']);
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


    } elseif(!isset($_REQUEST["edit"])) {
        // Open this page with the Edit button in 04-view.php
        header("Location: 04-view.php");
        exit;
    }
?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

    <title>Hello, world!</title>
    <style>
        a{
            text-decoration: none;
            color:white;
        }
    </style>
  </head>
  <body>
    <div class="container">
        <div class="row">
            <div class="col-sm-4">
                <?php
                    include "01-database-connection.php";
                    if(isset($_REQUEST['edit'])){
                        $stmt = mysqli_prepare($conn, "select * from emp where id = ?");
                        mysqli_stmt_bind_param($stmt, "i", $_REQUEST['id']);
                        mysqli_stmt_execute($stmt);
                        $result = mysqli_stmt_get_result($stmt);
                        $row = mysqli_fetch_assoc($result);
                    }
                ?>
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="form-group mb-3">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" name="name" id="name"
                        value="<?php if(isset($row['name'])){ echo htmlspecialchars((string)$row['name']);} ?>">
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="roll">Roll</label>
                        <input type="text" class="form-control" name="roll" id="name"
                        value="<?php if(isset($row['roll'])){ echo htmlspecialchars((string)$row['roll']);} ?>">
                    </div>

                    <div class="form-group mb-3">
                        <label for="address">Address</label>
                        <input type="text" class="form-control" name="address" id="name"
                        value="<?php if(isset($row['address'])){ echo htmlspecialchars((string)$row['address']);} ?>">
                    </div>

                    <div class="form-group mb-3">
                        <label for="file"></label>
                        <input type="file" class="form-control" name="my_image" id="name"
                        value="<?php if(isset($row['image_url'])){ echo htmlspecialchars((string)$row['image_url']);} 
                        ?>">
                    </div>

                    <input type="hidden" name="id" value="<?php echo isset($row['id']) ? (int)$row['id'] : ''; ?>">
                    <button type="submit" class="btn btn-success" name="update">Update</button>
                    <button type="submit" class="btn btn-warning" name="view"><a href="04-view.php">View</a></button>
                </form>
            </div>
        </div>
    </div>


    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>

  </body>
</html>