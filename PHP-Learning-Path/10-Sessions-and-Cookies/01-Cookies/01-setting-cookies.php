<?php
    // syntax 
    // setcookie(name,value,expire,path,domain,secure,httponly);

    // Creating Simple Cookie
    // setcookie("username","Praduman");

    // adding an expiry time, here 1 day
    // setcookie("username","Praduman",time() + 86400 * 1 );

    // Reading/accessing cookie
    // We can read cookies with the $_COOKIE super global variable.
    // syntax - $_COOKIE["name"];

    // Example
    // echo $_COOKIE["username"];

    // Example 2
    // setcookie("cart","10");     // the value is a string, in single or double quotes
    // echo $_COOKIE["cart"];

    // Replace and Add Cookies

    setcookie("username","Praduman");
    // setcookie("username","Rajan");      // the value of username changes to Rajan

    // setcookie("userid","1011");         // adds a second cookie

    // echo $_COOKIE["username"];
    // echo $_COOKIE["userid"];

    // Deleting Cookie

    setcookie("username","Praduman", time()+ 86400*2);  // Creating cookie
    setcookie("username","Praduman", time()-3600);      // Deleting cookie
    



?>