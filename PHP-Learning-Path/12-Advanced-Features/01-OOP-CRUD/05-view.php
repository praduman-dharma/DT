<?php
    require_once('01-database.php');
    $res = $database->read();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Simple CRUD Application - READ Operation</title>
    <!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" >

<!-- Optional theme -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" >


<!-- Latest compiled and minified JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</head>
<body>
<div class="container">
    <div class="row">
    <h2>Read Operation in CRUD application</h2>
        <table class="table ">
        <thead>
            <tr>
                <th>#</th>
                <th>Full Name</th>
                <th>E-Mail</th>
                <th>Gender</th>
                <th>Age</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
                while($r = mysqli_fetch_assoc($res)){
                ?>
            <tr>
                <td><?php echo (int)$r['id']; ?></td>
                <td><?php echo htmlspecialchars($r['firstname'] . " " . $r['lastname']); ?></td>
                <td><?php echo htmlspecialchars((string)$r['email']); ?></td>
                <td><?php echo htmlspecialchars((string)$r['gender']); ?></td>
                <td><?php echo htmlspecialchars((string)$r['age']); ?></td>
                <td>
                    <a href="04-update.php?id=<?php echo (int)$r['id']; ?>">Edit</a>
                    <a href="03-delete.php?id=<?php echo (int)$r['id']; ?>">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
        </table>
    </div>
</div>
</body>
</html>