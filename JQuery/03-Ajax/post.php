<?php
    # Answer for the $.post() example in index.html
    # $_POST holds the data that was sent: name and lname.
    # htmlspecialchars() is needed because the page shows the answer as HTML.

    $name = $_POST["name"] ?? "";
    $lname = $_POST["lname"] ?? "";

    echo htmlspecialchars($name . " " . $lname);
?>
