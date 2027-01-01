<?php
    $db_host = "localhost";
    $db_user = "root";
    $db_password = "";
    $db_name = "dt";

    // Create Connection
    $conn = mysqli_connect($db_host,$db_user,$db_password,$db_name);
    
    // Check Connection
    if(!$conn){
        die("Connection Failed: " . mysqli_connect_error());
    } else {
        echo "Connection Successful<hr>";
    }

    // sql to Delete
    if(isset($_REQUEST['delete'])){
        $stmt = mysqli_prepare($conn, "DELETE FROM students where id = ?");
        mysqli_stmt_bind_param($stmt, "i", $_REQUEST['id']);
        if(mysqli_stmt_execute($stmt)){
            echo "Record Deleted";
        } 
        else {
            echo "Error Unable to Delete";
        }
    }

    if(isset($_REQUEST["update"])){
        if(($_REQUEST["name"] == "") || ($_REQUEST["roll"] == "") || ($_REQUEST["address"] == "")){
            echo "<small style='color:red'>Fill All Fields</small>";
        } 
        else {
            $name = $_REQUEST["name"];
            $roll = $_REQUEST["roll"];
            $address = $_REQUEST["address"];

            $stmt = mysqli_prepare($conn, "update students set name = ?, roll = ?, address = ? where id = ?");
            mysqli_stmt_bind_param($stmt, "sssi", $name, $roll, $address, $_REQUEST['id']);
            if(mysqli_stmt_execute($stmt)){
                echo "Updated";
            } 
            else {
                echo "Not Updated";
            }
        }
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
  </head>
  <body>
    <div class="container">
        <div class="row">
            <div class="col-sm-4">
                <?php
                    if(isset($_REQUEST['edit'])){
                        $stmt = mysqli_prepare($conn, "select * from students where id = ?");
                        mysqli_stmt_bind_param($stmt, "i", $_REQUEST['id']);
                        mysqli_stmt_execute($stmt);
                        $result = mysqli_stmt_get_result($stmt);
                        $row = mysqli_fetch_assoc($result);
                    }
                ?>
                <form action="" method="post">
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
                    <input type="hidden" name="id" value="<?php echo isset($row['id']) ? (int)$row['id'] : ''; ?>">
                    <button type="submit" class="btn btn-success" name="update">Update</button>
                </form>
            </div>
            <div class="col-sm-6 offset-sm-2">
                <?php
                    $sql = "select * from students";
                    $result = mysqli_query($conn,$sql);
                    if(mysqli_num_rows($result) > 0){
                        echo "<table class='table'>";
                            echo "<thead>";
                                echo "<tr>";
                                    echo "<th> ID </th>";
                                    echo "<th> Name </th>";
                                    echo "<th> Roll </th>";
                                    echo "<th> Address </th>";
                                    echo "<th> Action </th>";
                                echo "</tr>";
                            echo "</thead>";
                            echo "<tbody>";
                                while($row = mysqli_fetch_assoc($result)){
                                    echo "<tr>";
                                    echo "<td>". $row["id"] . "</td>";
                                    echo "<td>". htmlspecialchars((string)$row["name"]) . "</td>";
                                    echo "<td>". htmlspecialchars((string)$row["roll"]) . "</td>";
                                    echo "<td>". htmlspecialchars((string)$row["address"]) . "</td>";
                                    echo '<td><form action="" method="post">
                                            <input type="hidden" name="id" value='. $row['id'].'><input type="submit" class="btn btn-sm btn-warning" name="edit" value="Edit">
                                        </form></td>';
                                    echo '<td><form action="" method="post">
                                            <input type="hidden" name="id" value='. $row['id'].'><input type="submit" class="btn btn-sm btn-danger" name="delete" value="Delete">
                                        </form></td>';
                                    echo "</tr>";
                                } 
                             echo "</tbody>";
                        echo "</table>";
                    } else {
                        echo "0 Results";
                        }
                        ?>
                        
            </div>
        </div>
    </div>


    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>

  </body>
</html>