<?php
    $db_host = "localhost";
    $db_user= "root";
    $db_password = "";

    // Create Connection
    // Do not write a database name here, because the database does not exist yet
    $conn = mysqli_connect($db_host,$db_user,$db_password);

    // Check Connection
    if(!$conn){
        die("Connection Failed");
    }
        
    echo "Connected Successfully<hr>";

    // Sql query to Create database;
    $sql = "create database if not exists new_db";
    if(mysqli_query($conn,$sql)){
        echo "Database Created Successfully";
    } else {
        echo "Unable to Create Database";
    }

?>