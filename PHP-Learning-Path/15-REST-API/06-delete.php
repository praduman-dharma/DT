<?php

// Test in Postman: DELETE > URL: /15-REST-API/06-delete.php > Body > raw > {"sid":"2"} > Send.

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: DELETE');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers,Content-Type,Access-Control-Allow-Methods, Authorization, X-Ray-Requested-With');


// Without Validation 

// $data = json_decode(file_get_contents('php://input'), true);  // php://input > this can read any kind or data

// $student_id = $data["sid"];

// include("01-config.php");

// $sql = "DELETE from students WHERE id = {$student_id}";    

// if(mysqli_query($conn,$sql)){
//     echo json_encode(array("message" => "Student Record Deleted.","status" => True));
// } else {

//     echo json_encode(array("message" => "Student Record Not Deleted.","status" => false));

// }


// With the Validation.

$data = json_decode(file_get_contents('php://input'), true);  // php://input > this can read any kind or data

$student_id = $data["sid"] ?? 0;

include("01-config.php");

$stmt = mysqli_prepare($conn, "SELECT * from students WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);


if (mysqli_num_rows($result) > 0) {

    $stmt = mysqli_prepare($conn, "DELETE from students WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $student_id);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(array("message" => "Student Record Deleted.", "status" => True));
    } else {

        echo json_encode(array("message" => "Student Record Not Deleted.", "status" => false));
    }
} else {

    echo json_encode(array("message" => "No Record Found.", "status" => false));
}
