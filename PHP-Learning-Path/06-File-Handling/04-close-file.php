<?php
// __DIR__ is the folder of this file, so the path works from anywhere.

## fclose()

// The fclose() function closes an open file and frees the resources connected with it.

// It returns true if the file was closed and false otherwise.

// Syntax : fclose($file_handle);
// Ex : fclose($handle);

$handle = fopen(__DIR__ . "/sample-files/Text.txt","r");

while(!feof($handle)){
    $data = fgets($handle);
    echo $data . "<br>";
}


// fclose($handle);

$file = fclose($handle);
if($file){
    echo "File Closed";
}
