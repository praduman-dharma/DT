<?php
    /*
    Test in Postman: POST > URL: /15-REST-API/04-insert.php > Body > raw > {
                                            "sname": "Manoj Kumar",
                                            "sage": 25,
                                            "scity":"Bhopal"
                                        } 
                                        > send.
    */

    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST');
    header('Access-Control-Allow-Headers: Access-Control-Allow-Headers,Content-Type,Access-Control-Allow-Methods, Authorization, X-Requested-With');

    // X-Requested-With > many AJAX libraries send this header, so the server can recognise an AJAX request

    $data = json_decode(file_get_contents('php://input'), true);  // php://input > reads the raw data of the request body
    
    $name = $data["sname"];
    $age = $data["sage"];
    $city = $data["scity"];

    include("01-config.php");
    
    $stmt = mysqli_prepare($conn, "INSERT INTO students(student_name,age,city) VALUES (?,?,?)");
    mysqli_stmt_bind_param($stmt, "sis", $name, $age, $city);
    if(mysqli_stmt_execute($stmt)){
        echo json_encode(["message" => "Student Record Inserted.","status" => True]);
    
    } else {
    
        echo json_encode(["message" => "Student Record Not Inserted.","status" => false]);

    }
