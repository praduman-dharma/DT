<?php

    // Test in Postman: GET > URL: /15-REST-API/07-search.php?search=manoj > Send.

    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');

    // for searching using post method >
    // URL: /15-REST-API/07-search.php

    // $data = json_decode(file_get_contents('php://input'), true);  // php://input > reads the raw data of the request body
    
    // $search_value = $data["search"];

    // for searching using get method >
    // URL: /15-REST-API/07-search.php?search=praduman

    $search_value = isset($_GET['search']) ? $_GET['search'] : die() ;

    include("01-config.php");
    
    // The % wildcards go into the value, not into the SQL text
    $like = "%{$search_value}%";
    $stmt = mysqli_prepare($conn, "SELECT * from students WHERE student_name LIKE ?");
    mysqli_stmt_bind_param($stmt, "s", $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    
    if(mysqli_num_rows($result) > 0){
        $output = mysqli_fetch_all($result, MYSQLI_ASSOC);
    
        echo json_encode($output);  // json_encode converts an array to JSON
    
    } else {
    
        echo json_encode(["message" => "No Search Found.","status" => false]);
    }

?>