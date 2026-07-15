<?php
$a = 10;
$b = 20;
$c = 30;
$d = 40;

$add = $a + $b;
$sub = $c - $b;
$mul = $d * $a;
$div = $b / $a;

$total = $add + $sub + $mul + $div;
$ave = $total / 4;

echo "The sum of $a and $b is: $add. <br> the difference between $c and $b is: $sub.
 <br> the product of $a and $d is $mul. <br> the division of $d and $b is $div.
 <br> the total of all result is $total. <br>the average of all result is $ave.";   

?>