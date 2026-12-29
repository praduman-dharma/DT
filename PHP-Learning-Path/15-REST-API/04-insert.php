<?php
    /*
    Test this endpoint at /15-REST-API/04-insert.php with the documented request body:
                                            "sname": "Manoj Kumar",
                                            "sage": 25,
                                            "scity":"Bhopal"
                                        } 
                                        > send.
    */

    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST');
    header('Access-Control-Allow-Headers: Access-Control-Allow-Headers,Content-Type,Access-Control-Allow-Methods, Authorization, X-Ray-Requested-With');

    // X-Ray-Requested-With > this is use for inserting data that comes from ajax only

    $data = json_decode(file_get_contents('php://input'), true);  // php://input > this can read any kind or data
    
    $name = $data["sname"];
    $age = $data["sage"];
    $city = $data["scity"];

    include("01-config.php");
    
    $stmt = mysqli_prepare($conn, "INSERT INTO students(student_name,age,city) VALUES (?,?,?)");
    mysqli_stmt_bind_param($stmt, "sis", $name, $age, $city);
    if(mysqli_stmt_execute($stmt)){
        echo json_encode(array("message" => "Student Record Inserted.","status" => True));
    
    } else {
    
        echo json_encode(array("message" => "Student Record Not Inserted.","status" => false));

    }
