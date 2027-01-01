<?php
// __DIR__ is the folder of this file, so the path works from anywhere.

// $handle = fopen(__DIR__ . "/sample-files/Paragraph.txt","r");
$handle = fopen(__DIR__ . "/sample-files/Text.txt","r");
// echo fgets($handle);     // It reads only the first line.
                            // To read the second, third and other lines, use a loop.

// feof($handle) >> this function returns true when we reach the end of the file.

while(!feof($handle)){
    $data = fgets($handle);
    echo $data . "<br>";
}

fclose($handle);
