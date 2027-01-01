<?php
    # Passing an array to a function

    // $marks = [10,20,30,40];  // defining array
    // function total($subject)      // Array Parameter
    // {
    //     $sum = 0;
    //     foreach($subject as $num)
    //     {
    //         $sum = $sum + $num;
    //     }
    //     return $sum;
    // }

    // echo total($marks);           // Passing Array marks

    # Example 2

    $marks = [10,20,30,40];  
    function total($subject = [10,20,30])   // Default argument
    {
        $sum = 0;
        foreach($subject as $num)
        {
            $sum = $sum + $num;
        }
        return $sum;
    }
    
    // echo total($marks);                       // Passing Array marks
    // echo total();       
    
    
    # Returning an array from a function
    # A function can return only one value,
    # but that value can be an array with many values.

    function mathop($num1, $num2)
    {
        $sum = $num1 + $num2;       // 50 + 10 = 60
        $sub = $num1 - $num2;       // 50 - 10 = 40
        $mul = $num1 * $num2;       // 50 * 10 = 500
        $div = $num1 / $num2;       // 50 / 10 = 5

        $solution = [$sum,$sub,$mul,$div];

        return $solution;
    }

    $arthop = mathop(50,10);
    echo "Sum = " . $arthop[0] . "<br>";
    echo "Sub = " . $arthop[1] . "<br>";
    echo "Mul = " . $arthop[2] . "<br>";
    echo "Div = " . $arthop[3] . "<br>";
?>