<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        // echo $_REQUEST["family"];            # prints everything in one line

        $famdata = $_REQUEST["family"];         # prints every name on a new line
        echo str_replace("\n","<br>",$famdata);
    ?>
</body>
</html>