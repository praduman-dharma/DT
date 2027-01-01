<?php
    // include loads another file, so we can use the same code in many pages
    include("02-header-file.php");      // loads the header
?>
    <h2>Main Content</h2>

<?php include("03-footer-file.php");   // loads the footer

// include - if the file does not exist, PHP shows a warning and the rest of the code still runs.
// require - if the file does not exist, PHP shows an error and the script stops.
// Example

require("02-header-file.php");
echo " This runs after the required file is loaded.";
?>