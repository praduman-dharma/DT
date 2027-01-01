<?php

session_start(); // starts the session or opens the current one

if(isset($_SESSION['page_count']))
{
     $_SESSION['page_count'] += 1;
}
else
{
     $_SESSION['page_count'] = 1;
}
 echo 'You are visitor number ' . $_SESSION['page_count'];

?>

<?php

//  session_destroy(); // destroys the entire session

?>