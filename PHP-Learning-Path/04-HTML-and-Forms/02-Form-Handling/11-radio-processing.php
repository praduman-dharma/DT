<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        # Read a Radio Button
        # Open 10-radio-form.html first and submit the form.
        # isset() checks that the user selected an option.

        if(isset($_REQUEST["ready"])){
            echo $_REQUEST["ready"];
        } else {
            echo "Please select your Gender...";
        }
    ?>
</body>
</html>