<?php
    # strlen(String) - This function returns the length of a string. It also counts spaces.
    // echo strlen("GeekyShows");
    // $length = strlen("Geeky Shows");
    // echo $length;

    
    // $name = "GeekyShows";
    // $length = strlen($name);
    // echo $length;
    
    
    # strtoupper(String) - This function is used to convert a string to uppercase.
    # strtolower(String) - This function is used to convert a string to lowercase.
    // $name = "GeekyShows";
    // echo strtoupper($name);
    // echo strtolower($name);

    $name = "Praduman is a good boy";
    echo $name ."<br>";
    echo str_word_count($name) ."<br>";     # counts the words in the string
    echo strrev($name) ."<br>";             # reverses the string
    echo strpos($name,"is") . "<br>";                # finds the position of "is", starting from 0
    echo strpos($name,"good") . "<br>";              # finds the position of "good"
    echo str_replace("good","bad",$name) . "<br>";   # replaces good with bad
    echo str_repeat($name,4) . "<br>";             # repeats $name 4 times
    // echo "<pre>" ."     This is str" . "</pre>"    # prints the text with its spaces
    echo "<pre>";
    echo rtrim("       This is good boy     ");   # removes spaces from the right
    echo "<br>";
    echo ltrim("       This is good boy     ");   # removes spaces from the left
    echo "</pre>";

    # There are many more string functions. See php.net/manual/en/ref.strings.php
?>