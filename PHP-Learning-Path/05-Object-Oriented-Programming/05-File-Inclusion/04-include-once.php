<?php
    // include_once and require_once

    // include_once  - ek hi bar load hoga ,ek se jyada bar load nahi hoga,it reduces page 
    // loading time

    // require_once - sirf ek hi bar require hoga,



    include_once("02-header-file.php");  
    include_once("02-header-file.php");  // It loads the file only once.
?>
    <h2>Main Content</h2>

<?php include("03-footer-file.php"); ?>
