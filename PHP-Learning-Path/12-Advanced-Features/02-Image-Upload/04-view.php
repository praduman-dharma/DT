<?php include "01-database-connection.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View</title>
    <style>
        body{
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap:wrap;
            min-height: 100vh;
        }
        .alb{
            width: 200px;
            height: 200px;
            padding: 5px;
        }
        .alb img{
            width: 100%;
            height: 100%;
        }
        a{
            text-decoration:none;
            color:black;
        }
    </style>
</head>
<body>
    <?php
        # Show the Uploaded Images
        # The database stores only the image name. The file is in the uploads folder.
        # order by id desc shows the newest image first.
    ?>
    <a href="02-index.php">&#8592;</a>
    <?php
        $sql = "select * from images order by id desc";
        $res = mysqli_query($conn, $sql);

        if(mysqli_num_rows($res) > 0){
            while($images = mysqli_fetch_assoc($res)){  ?>

            <div class="alb">
                <img src="uploads/<?=htmlspecialchars((string)$images['image_url'])?>">
            </div>

    <?php }  }?>
</body>
</html>