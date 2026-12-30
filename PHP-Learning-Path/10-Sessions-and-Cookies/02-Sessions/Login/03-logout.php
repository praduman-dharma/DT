<?php
    # Logout
    # session_start() is needed first to open the current session.
    # session_destroy() deletes its data, then the user goes back to the login page.

    session_start();
    session_destroy();
    header('Location: 01-login.php');
    
?>