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
        # Read All Fields with a Loop
        # Open 08-multi-field-form.html first and submit the form.
        # $_REQUEST is an array: the key is the field name, the value is the data.
        # is_array() finds fields that have many values, such as a listbox.

        foreach($_REQUEST as $key => $value){
            if(is_array($value)){
                foreach($value as $data){
                    echo $key . "=" . $data. "<br>";
                }
            }
            else {
                echo $key . "=" . $value . "<br>";
            }
        }
    ?>
</body>
</html>