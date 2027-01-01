<?php
    // include_once and require_once

    // include_once - loads the file only once. If the file is already loaded, it is skipped.
    //                If the file does not exist, the script shows a warning and continues.

    // require_once - also loads the file only once.
    //                If the file does not exist, the script stops with an error.

    include_once("02-header-file.php");
    include_once("02-header-file.php");  // skipped, the file is already loaded
?>
    <h2>Main Content</h2>

<?php include("03-footer-file.php"); ?>
