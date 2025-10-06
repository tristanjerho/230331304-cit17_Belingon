
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHPexercise</title>
</head>
<body>
  <?php
// 1. Introduce Yourself
$name = "Tristan";
$age = 21;
$fav_color = "blue";
echo "1. Hi, I'm $name, I am $age years old, and my favorite color is $fav_color.<br><br>";

// 2. Simple Math
$a = 10;
$b = 5;
echo "2. Sum: " . ($a + $b) . "<br>";
echo "Difference: " . ($a - $b) . "<br>";
echo "Product: " . ($a * $b) . "<br>";
echo "Quotient: " . ($a / $b) . "<br><br>";

// 3. Area and Perimeter of a Rectangle
$length = 8;
$width = 4;
$area = $length * $width;
$perimeter = 2 * ($length + $width);
echo "3. Area: $area, Perimeter: $perimeter<br><br>";

// 4. Temperature Converter
$celsius = 25;
$fahrenheit = ($celsius * 9/5) + 32;
echo "4. $celsius °C = $fahrenheit °F<br><br>";

// 5. Swapping Variables
$x = 7;
$y = 3;
$temp = $x;
$x = $y;
$y = $temp;
echo "5. After swapping: x = $x, y = $y<br><br>";

// 6. Salary Calculator
$basic_salary = 20000;
$allowance = 5000;
$deduction = 3000;
$net_salary = $basic_salary + $allowance - $deduction;
echo "6. Net Salary: $net_salary<br><br>";

// 7. BMI Calculator
$weight = 70; // kg
$height = 1.75; // m
$bmi = $weight / ($height * $height);
echo "7. BMI: " . round($bmi, 2) . "<br><br>";

// 8. String Manipulation
$sentence = "PHP is a powerful scripting language.";
echo "8. Characters: " . strlen($sentence) . "<br>";
echo "Words: " . str_word_count($sentence) . "<br>";
echo "Uppercase: " . strtoupper($sentence) . "<br>";
echo "Lowercase: " . strtolower($sentence) . "<br><br>";

// 9. Bank Account Simulation
$balance = 1000;
$deposit = 500;
$withdraw = 300;
$balance = $balance + $deposit - $withdraw;
echo "9. Final Balance: $balance<br><br>";

// 10. Simple Grading System
$math = 85;
$english = 92;
$science = 78;
$average = ($math + $english + $science) / 3;

if ($average >= 90) {
    $grade = "A";
} elseif ($average >= 80) {
    $grade = "B";
} elseif ($average >= 70) {
    $grade = "C";
} elseif ($average >= 60) {
    $grade = "D";
} else {
    $grade = "F";
}
echo "10. Average: " . round($average, 2) . " | Grade: $grade<br><br>";

// 11. Currency Converter
$php_amount = 1000;
$usd_rate = 0.018;
$eur_rate = 0.016;
$jpy_rate = 2.65;
echo "11. $php_amount PHP = " . ($php_amount * $usd_rate) . " USD<br>";
echo "$php_amount PHP = " . ($php_amount * $eur_rate) . " EUR<br>";
echo "$php_amount PHP = " . ($php_amount * $jpy_rate) . " JPY<br><br>";

// 12. Travel Cost Estimator
$distance = 150; // km
$fuel_consumption = 15; // km per liter
$fuel_price = 65; // per liter
$fuel_needed = $distance / $fuel_consumption;
$travel_cost = $fuel_needed * $fuel_price;
echo "12. Estimated Travel Cost: " . round($travel_cost, 2) . " PHP<br>";
?>
  
</body>
</html>
