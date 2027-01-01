<?php
   # A string is a group of characters
   # Ex 
        // "Welcome";
        // "Geeky Shows";
        // 'Hello World';
        // $name = "Geeky Shows";
        // $comp = "dell";
        // $set = 'gem';
        // echo "Geeky Shows";
        // echo 'Hello World';

    # A string literal can be specified in four different ways
    // 1.Single Quoted
    //     Ex : - 'Geeky Shows'
    // 2.Double Quoted
    //     Ex : - "Geeky Shows"
    // 3.heredoc - It works like double quotes, so it can also print
    //             the value of a variable.

    #  Example of heredoc
    // echo<<<MYDATA
    // <b>This is first line</b>
    // This is "second line"
    // This is third line
    // MYDATA;

    // 4.nowdoc - It works like single quotes.

    #  Example of nowdoc
    // echo<<< 'MYDATA'
    // <b>This is first line</b>
    // This is "second line"
    // This is third line
    // MYDATA;

    # Access Character in String
    $name = "GeekyShows";
    echo $name[0] . "<br>";          # G

    # Difference between Single Quote and Double Quote

    // 1. A single-quoted string is literal, it is printed as it is. In a double-quoted string, variables are replaced by their values.

    // Example
    $number = 564;
    echo "$number <br>";             # 564, it prints the value of $number
    echo '$number';                  # $number, it prints the text as it is

    // 2.
    // # We can't use a single quote within single quotes.
    // # We can't use a double quote within double quotes.
    // Example
    // echo 'I am 'PHP' <br>';     # it will show you error
    // echo "I am "PHP" <br>";

    // 3.
    // # We can use a double quote within single quotes.
    // # We can use a single quote within double quotes.
    // Example
    // echo 'I am "PHP" <br>';     # it will not show error
    // echo "I am 'PHP' <br>";

    // 4.
    # Use the escape character \ to write a double quote within double quotes.
    # Use the escape character \ to write a single quote within single quotes.
    // Example
    // echo 'I am \'PHP\' <br>';    # a single quote inside single quotes
    // echo "I am \"PHP\" <br>";    # a double quote inside double quotes
    // echo '\\';                   # it will print only 1 \  and skip 1 \
?>