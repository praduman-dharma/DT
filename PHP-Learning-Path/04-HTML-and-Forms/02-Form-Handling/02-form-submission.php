<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Form Submitted</h1>
    <?php

        // IMPORTANT - First run 01-basic-form.html file, it will run automatically 
        // If you run this file directly in browser, you may see undefined variable errors
        // This file (02-form-submission.php) processes form data from 01-basic-form.html
        //
        // Navigation:
        // Previous file: 01-basic-form.html (the form)
        // This file: 02-form-submission.php (processes the submission)
        // Next file: 03-text-field-form.html (text field example)

        // if you submitted the data using method GET, use this for accessing data
        // echo $_GET["username"];
        // echo $_GET["pass"];

        // if you submitted the data using method POST, use this for accessing data
        // echo $_POST["username"];
        // echo $_POST["pass"];
        
        // if you submitted the data using method POST OR method GET you can access that
        // data by $_REQUEST (works for both GET and POST)

        if (isset($_REQUEST["username"]) && isset($_REQUEST["pass"])) {
            echo "Username: " . htmlspecialchars($_REQUEST["username"]) . "<br>";
            echo "Password: " . htmlspecialchars($_REQUEST["pass"]);
        } else {
            echo "Please submit the form first using 01-basic-form.html";
        }


    ?>
</body>
</html>