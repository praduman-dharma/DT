<?php

    // Test in Postman: POST > URL: /15-REST-API/03-fetch-single.php > Body > raw > {"sid":"2"} > Send.

    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');

    $data = json_decode(file_get_contents('php://input'), true);  // php://input > reads the raw data of the request body
    
    $student_id = $data["sid"] ?? 0;

    include("01-config.php");
    
    $stmt = mysqli_prepare($conn, "SELECT * from students WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $student_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    
    if(mysqli_num_rows($result) > 0){
        $output = mysqli_fetch_all($result, MYSQLI_ASSOC);
    
        echo json_encode($output);  // json_encode converts an array to JSON
    
    } else {
    
        echo json_encode(["message" => "No Record Found.","status" => false]);
    }

?>