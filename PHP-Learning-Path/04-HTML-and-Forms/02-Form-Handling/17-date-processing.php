<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    # strtotime() converts the date text to a timestamp
    # date() shows the timestamp in the format we want
    
    echo "Date of Birth :";
    $new_date = date("d-m-Y",strtotime($_REQUEST["d"]));
    echo $new_date;
    ?>
</body>
</html>