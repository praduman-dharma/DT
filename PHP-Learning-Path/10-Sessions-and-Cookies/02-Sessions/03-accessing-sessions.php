<?php
    session_start();

    // Run 02-storing-session-data.php first, it sets this value
    echo $_SESSION["favcolor"] ?? "favcolor is not set yet ";         // Accessing data of session variable

    // print_r($_SESSION);         //  It will show all the session variable values

    // to change a session variable, just overwrite it
    $_SESSION["favcolor"] = "Blue";

    print_r($_SESSION);

?>