<?php
// 1. Print "Hello, World!"
echo "Hello, World!<br>";

// 2. Declare variables and print them
$name = "Anas";
$age = 25;
$city = "Amman";
echo "Name: $name, Age: $age, City: $city<br>";

// 3. Swap two numbers without a third variable
$a = 5;
$b = 10;
$a = $a + $b;
$b = $a - $b;
$a = $a - $b;
echo "a = $a, b = $b<br>";

// 4. Sum of two numbers
$num1 = 7;
$num2 = 3;
$sum = $num1 + $num2;
echo "Sum = $sum<br>";

// 5. Product of two numbers
$product = $num1 * $num2;
echo "Product = $product<br>";

// 6. Remainder of division
$remainder = $num1 % $num2;
echo "Remainder = $remainder<br>";

// 7. Average of three numbers
$n1 = 5; $n2 = 10; $n3 = 15;
$average = ($n1 + $n2 + $n3) / 3;
echo "Average = $average<br>";

// 8. Celsius to Fahrenheit
$celsius = 25;
$fahrenheit = ($celsius * 9/5) + 32;
echo "$celsius °C = $fahrenheit °F<br>";

// 9. Hours to minutes and seconds
$hours = 2;
$minutes = $hours * 60;
$seconds = $hours * 3600;
echo "$hours hours = $minutes minutes = $seconds seconds<br>";

// 10. Square and cube
$number = 4;
$square = $number ** 2;
$cube = $number ** 3;
echo "Square = $square, Cube = $cube<br>";
?>
<?php
// 11. Even or odd
$num = 7;
if($num % 2 == 0) echo "$num is even<br>";
else echo "$num is odd<br>";

// 12. Positive, negative, or zero
$num = -3;
if($num > 0) echo "Positive<br>";
elseif($num < 0) echo "Negative<br>";
else echo "Zero<br>";

// 13. Largest of three numbers
$a = 5; $b = 10; $c = 3;
$largest = max($a, $b, $c);
echo "Largest = $largest<br>";

// 14. Leap year
$year = 2024;
if(($year % 4 == 0 && $year % 100 != 0) || ($year % 400 == 0))
    echo "$year is a leap year<br>";
else echo "$year is not a leap year<br>";

// 15. Eligible to vote
$age = 20;
if($age >= 18) echo "Eligible to vote<br>";
else echo "Not eligible<br>";

// 16. Grade based on marks
$marks = 85;
if($marks >= 90) $grade = "A";
elseif($marks >= 75) $grade = "B";
elseif($marks >= 50) $grade = "C";
else $grade = "F";
echo "Grade = $grade<br>";

// 17. Vowel or consonant
$char = 'a';
if(in_array(strtolower($char), ['a','e','i','o','u'])) echo "$char is vowel<br>";
else echo "$char is consonant<br>";

// 18. Day of the week using switch
$day = 3;
switch($day){
    case 1: echo "Monday<br>"; break;
    case 2: echo "Tuesday<br>"; break;
    case 3: echo "Wednesday<br>"; break;
    case 4: echo "Thursday<br>"; break;
    case 5: echo "Friday<br>"; break;
    case 6: echo "Saturday<br>"; break;
    case 7: echo "Sunday<br>"; break;
    default: echo "Invalid day<br>";
}

// 19. Divisible by 5 and 11
$num = 55;
if($num % 5 == 0 && $num % 11 == 0) echo "$num is divisible by 5 and 11<br>";
else echo "$num is not divisible by 5 and 11<br>";

// 20. Absolute value
$num = -15;
echo "Absolute = " . abs($num) . "<br>";
?>
<?php
// 21. Numbers from 1 to 10
for($i=1;$i<=10;$i++){
    echo $i." ";
}
echo "<br>";

// 22. Even numbers 1 to 50
for($i=2;$i<=50;$i+=2){
    echo $i." ";
}
echo "<br>";

// 23. Odd numbers 1 to 50
for($i=1;$i<=50;$i+=2){
    echo $i." ";
}
echo "<br>";

// 24. Multiplication table of a number
$num = 5;
for($i=1;$i<=10;$i++){
    echo "$num x $i = ".($num*$i)."<br>";
}

// 25. Sum of first 100 natural numbers
$sum = 0;
for($i=1;$i<=100;$i++){
    $sum += $i;
}
echo "Sum of 1 to 100 = $sum<br>";

// 26. Factorial of a number
$num = 5;
$fact = 1;
for($i=1;$i<=$num;$i++){
    $fact *= $i;
}
echo "Factorial of $num = $fact<br>";

// 27. Fibonacci series up to n terms
$n = 10;
$a = 0; $b = 1;
echo "Fibonacci: $a $b ";
for($i=3;$i<=$n;$i++){
    $c = $a + $b;
    echo $c." ";
    $a = $b;
    $b = $c;
}
echo "<br>";

// 28. Reverse a number
$num = 1234;
$rev = 0;
$temp = $num;
while($temp > 0){
    $rev = ($rev * 10) + ($temp % 10);
    $temp = (int)($temp / 10);
}
echo "Reverse of $num = $rev<br>";

// 29. Count digits in a number
$num = 12345;
$count = strlen((string)$num);
echo "Number of digits = $count<br>";

// 30. Sum of digits of a number
$num = 1234;
$sum = 0;
$temp = $num;
while($temp > 0){
    $sum += $temp % 10;
    $temp = (int)($temp / 10);
}
echo "Sum of digits = $sum<br>";
?>
<?php
// 31. Create array and print
$arr = [5, 10, 15, 20];
print_r($arr);
echo "<br>";

// 32. Maximum number in array
echo "Max = ".max($arr)."<br>";

// 33. Minimum number in array
echo "Min = ".min($arr)."<br>";

// 34. Sum of elements
echo "Sum = ".array_sum($arr)."<br>";

// 35. Average of elements
echo "Average = ".(array_sum($arr)/count($arr))."<br>";

// 36. Count even and odd elements
$even = $odd = 0;
foreach($arr as $val){
    if($val % 2 == 0) $even++;
    else $odd++;
}
echo "Even = $even, Odd = $odd<br>";

// 37. Sort ascending
sort($arr);
print_r($arr);
echo "<br>";

// 38. Sort descending
rsort($arr);
print_r($arr);
echo "<br>";

// 39. Search for an element
$search = 15;
if(in_array($search,$arr)) echo "$search found<br>";
else echo "$search not found<br>";

// 40. Remove duplicates
$arr = [1,2,2,3,4,4,5];
$arr_unique = array_unique($arr);
print_r($arr_unique);
echo "<br>";
?>
<?php
$str = "Hello World";

// 41. Length of string
echo "Length = ".strlen($str)."<br>";

// 42. Count vowels
$vowels = preg_match_all('/[aeiouAEIOU]/', $str, $matches);
echo "Vowels = $vowels<br>";

// 43. Reverse string without built-in function
$rev = "";
for($i=strlen($str)-1;$i>=0;$i--){
    $rev .= $str[$i];
}
echo "Reverse = $rev<br>";

// 44. Palindrome check
$clean = strtolower(str_replace(' ','',$str));
$rev = strrev($clean);
if($clean == $rev) echo "Palindrome<br>";
else echo "Not Palindrome<br>";

// 45. Uppercase & lowercase
echo "Uppercase = ".strtoupper($str)."<br>";
echo "Lowercase = ".strtolower($str)."<br>";

// 46. Replace spaces with underscores
echo str_replace(' ','_',$str)."<br>";

// 47. Count words
echo "Word count = ".str_word_count($str)."<br>";

// 48. First occurrence of a word
$word = "World";
$pos = strpos($str,$word);
if($pos !== false) echo "'$word' found at position $pos<br>";
else echo "'$word' not found<br>";

// 49. Concatenate two strings
$str1 = "Hello"; $str2 = "PHP";
echo $str1." ".$str2."<br>";

// 50. Check substring
$substr = "lo";
if(strpos($str,$substr) !== false) echo "'$substr' found in string<br>";
else echo "'$substr' not found<br>";
?>
