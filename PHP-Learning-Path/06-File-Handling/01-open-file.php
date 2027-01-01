<?php
// __DIR__ is the folder of this file, so the path works from anywhere.

// $handle = fopen("C:\wamp64\www\phpFilesFunction\Text.txt","r");  // Open a file from another directory
// $handle = fopen("https://www.google.com","r");                   // Open a URL

// You can use die() while opening a file. If the file can't be opened,
// die() shows the message and stops the script. The code after it does not run.

$handle = fopen(__DIR__ . "/sample-files/Text.txt","r") or die("Can't open the file");

if($handle){
    echo "File Opened";
} else {
    echo "File Not Opened";
}

fclose($handle);
