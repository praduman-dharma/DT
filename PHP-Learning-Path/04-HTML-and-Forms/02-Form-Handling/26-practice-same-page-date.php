<?php
    # Practice: Date Form on the Same Page
    # Before submit the form is shown, after submit the date is shown.
    # strtotime() converts the date text to a timestamp,
    # and date("d-m-Y") shows it as day-month-year.

    if(isset($_POST["submit"])){
        echo "Date of Birth :";
        $new_date = date("d-m-Y",strtotime($_REQUEST["d"]));
        echo $new_date;
    } else { 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   
    <form action="" method="post">
        Date of Birth<input type="date" name="d" value="<?php echo date('Y-m-d') ?>">
        <input type="submit" name="submit">
    </form>
</body>
</html>

<?php } ?>

