<?php
    require_once('01-database.php');
    $id = $_GET['id'];

    $res = $database->delete($id);
    if($res){
        header('location:05-view.php');
    } else {
        echo "Failed to Delete Record";
    }

?>