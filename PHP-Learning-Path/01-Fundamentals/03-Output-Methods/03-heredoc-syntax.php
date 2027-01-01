<?php
    # heredoc - It works like double quotes.
    # Since PHP 7.3 the closing word (MYDATA) can be indented, as below.

    // echo<<<MYDATA
    // <b>This is first line</b>
    // This is "second line"
    // This is third line
    // MYDATA;

    // $info = <<<MYDATA
    // <b>This is first line</b>
    // This is "second line"
    // This is third line.
    // MYDATA;
    // echo $info;

    # nowdoc - It works like single quotes.

    # Example of nowdoc

    // echo<<< 'MYDATA'
    // <b>This is first line</b>
    // This is "second line"
    // This is third line
    // MYDATA;

    $info = <<< 'MYDATA'
    <b>This is first line</b>
    This is "second line"
    This is third line.
    MYDATA;
    echo $info;

?>