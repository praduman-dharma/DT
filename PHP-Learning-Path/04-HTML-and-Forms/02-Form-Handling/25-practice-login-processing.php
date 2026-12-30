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
    # Practice: Check a Login Name
    # Open 24-practice-login-form.html first and submit the form.
    # The message is shown only when the name is "Hello".

    if($_REQUEST["name"] == "Hello"){
        echo "<h1> Login Succefull </h1>";
    }
      ?>
</body>
</html>