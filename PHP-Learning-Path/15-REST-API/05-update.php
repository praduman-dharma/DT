<?php

    // Test in Postman: PUT > URL: /15-REST-API/05-update.php > Body > raw > {"sid":"2","sname":"Manoj Kumar","sage":25,"scity":"Bhopal"} > Send.

    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: PUT');
    header('Access-Control-Allow-Headers: Access-Control-Allow-Headers,Content-Type,Access-Control-Allow-Methods, Authorization, X-Ray-Requested-With');

    // X-Ray-Requested-With > this is use for inserting data that comes from ajax only

    $data = json_decode(file_get_contents('php://input'), true);  // php://input > this can read any kind or data
    
    $id = $data["sid"];
    $name = $data["sname"];
    $age = $data["sage"];
    $city = $data["scity"];

    include("01-config.php");
    
    $stmt = mysqli_prepare($conn, "UPDATE students set student_name = ?, age = ?, city = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "sisi", $name, $age, $city, $id);
    if(mysqli_stmt_execute($stmt)){
        echo json_encode(array("message" => "Student Record Updated.","status" => True));
    } else {
    
        echo json_encode(array("message" => "Student Record Not Updated.","status" => false));

    }
