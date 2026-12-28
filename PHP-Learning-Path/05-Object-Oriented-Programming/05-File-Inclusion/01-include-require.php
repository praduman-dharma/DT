<?php
    // include function - it helps in handling multiple php files in proper way
    include("02-header-file.php");      // this will include content of header file
?>
    <h2>Main Content</h2>

<?php include("03-footer-file.php");   // this will include content of footer

// include - agar file exist nahi hogi to bhi aage ka block of code run karega 
// lekin in 
// require - agar file exist nahi hogi to aage ka block of code run NAHI karega
// Example

require("02-header-file.php");
echo " This runs after the required file is loaded.";
?>