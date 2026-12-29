<?php
    require_once('01-database.php');
    if(!isset($_GET['id'])){
        header('location:05-view.php');     // open this page with the Delete link
        exit;
    }
    $id = $_GET['id'];

    $res = $database->delete($id);
    if($res){
        header('location:05-view.php');
    } else {
        echo "Failed to Delete Record";
    }

?>