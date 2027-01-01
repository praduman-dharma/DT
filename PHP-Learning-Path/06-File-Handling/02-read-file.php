<?php
// __DIR__ is the folder of this file, so the path works from anywhere.

#### Reading a File
// while loop
// feof() function
// fgets() function

### feof() function

// feof() >> this function returns true when we reach the end of the file.
//        >> It is useful in a loop when we don't know how long the file is.

// Syntax : feof($file_handle);
// Ex :     feof($handle);

## fgets() function

// This function reads a single line from a file.
// You pass it the file handle of an open file and, if you want, a length.

// Syntax : fgets($file_handle,length);
// Ex : fgets($handle);

// If no length is given, it reads until the end of the line.

// echo file_exists(__DIR__ . "/sample-files/myfile.txt");    // prints 1 if the file exists, nothing if it does not

// readfile() prints the whole file and returns the number of bytes
// $a = readfile(__DIR__ . "/sample-files/myfile.txt");
// echo $a;

$myfile = fopen(__DIR__ . "/sample-files/myfile.txt","r");
// echo fread($myfile,filesize(__DIR__ . "/sample-files/myfile.txt"));    // Read the whole file
echo fgets($myfile);        // reads only the first line of the file
echo fgetc($myfile);        // reads one character, here the first letter of the next line
fclose($myfile);
