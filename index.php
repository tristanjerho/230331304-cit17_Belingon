<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Exercises</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
            color: #333;
        }
        header {
            background-color: #333;
            color: white;
            padding: 20px;
            text-align: center;
        }
        nav {
            background-color: #444;
            padding: 10px;
            text-align: center;
        }
        nav a {
            color: white;
            margin: 0 15px;
            text-decoration: none;
            font-size: 18px;
        }
        nav a:hover {
            text-decoration: underline;
        }
        .container {
            padding: 20px;
        }
        h2 {
            color: #333;
        }
        footer {
            background-color: #333;
            color: white;
            padding: 10px;
            text-align: center;
            position: fixed;
            width: 100%;
            bottom: 0;
        }
        .exercise {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 15px;
            margin-bottom: 20px;
        }
        .exercise h3 {
            margin-top: 0;
        }
    </style>
</head>
<body>

<header>
    <h1>Welcome to PHP Exercises</h1>
    <p>Explore various PHP exercises and learn coding concepts</p>
</header>

<nav>
    <a href="#exercise1">Exercise 1</a>
    <a href="#exercise2">Exercise 2</a>
    <a href="#exercise3">Exercise 3</a>
    <a href="#exercise4">Exercise 4</a>
    <a href="#exercise5">Exercise 5</a>
    <a href="#exercise6">Exercise 6</a>
    <a href="#exercise7">Exercise 7</a>
    <a href="#exercise8">Exercise 8</a>
    <a href="#exercise9">Exercise 9</a>
    <a href="#exercise10">Exercise 10</a>
    <a href="#exercise11">Exercise 11</a>
    <a href="#exercise12">Exercise 12</a>
</nav>

<div class="container">
    <div class="exercise" id="exercise1">
        <h3>1. Introduce Yourself</h3>
        <?php
        $name = "Tristan";
        $age = 21;
        $fav_color = "blue";
        echo "Hi, I'm $name, I am $age years old, and my favorite color is $fav_color.";
        ?>
    </div>
    <div class="exercise" id="exercise2">
        <h3>2. Simple Math</h3>
        <?php
        $a = 10;
        $b = 5;
        echo "Sum: " . ($a + $b) . "<br>";
        echo "Difference: " . ($a - $b) . "<br>";
        echo "Product: " . ($a * $b) . "<br>";
        echo "Quotient: " . ($a / $b) . "<br>";
        ?>
    </div>
    <div class="exercise" id="exercise3">
        <h3>3. Area and Perimeter of a Rectangle</h3>
        <?php
        $length = 8;
        $width = 4;
        $area = $length * $width;
        $perimeter = 2 * ($length + $width);
        echo "Area: $area, Perimeter: $perimeter";
        ?>
    </div>
    <div class="exercise" id="exercise4">
        <h3>4. Temperature Converter</h3>
        <?php
        $celsius = 25;
        $fahrenheit = ($celsius * 9/5) + 32;
        echo "$celsius °C = $fahrenheit °F";
        ?>
    </div>
    <div class="exercise" id="exercise5">
        <h3>5. Swapping Variables</h3>
        <?php
        $x = 7;
        $y = 3;
        $temp = $x;
        $x = $y;
        $y = $temp;
        echo "After swapping: x = $x, y = $y";
        ?>
    </div>
    <div class="exercise" id="exercise6">
        <h3>6. Salary Calculator</h3>
        <?php
        $basic_salary = 20000;
        $allowance = 5000;
        $deduction = 3000;
        $net_salary = $basic_salary + $allowance - $deduction;
        echo "Net Salary: $net_salary";
        ?>
    </div>
    <div class="exercise" id="exercise7">
        <h3>7. BMI Calculator</h3>
        <?php
        $weight = 70; // kg
        $height = 1.75; // m
        $bmi = $weight / ($height * $height);
        echo "BMI: " . round($bmi, 2);
        ?>
    </div>
    <div class="exercise" id="exercise8">
        <h3>8. String Manipulation</h3>
        <?php
        $sentence = "PHP is a powerful scripting language.";
        echo "Characters: " . strlen($sentence) . "<br>";
        echo "Words: " . str_word_count($sentence) . "<br>";
        echo "Uppercase: " . strtoupper($sentence) . "<br>";
        echo "Lowercase: " . strtolower($sentence) . "<br>";
        ?>
    </div>
    <div class="exercise" id="exercise9">
        <h3>9. Bank Account Simulation</h3>
        <?php
        $balance = 1000;
        $deposit = 500;
        $withdraw = 300;
        $balance = $balance + $deposit - $withdraw;
        echo "Final Balance: $balance";
        ?>
    </div>
    <div class="exercise" id="exercise10">
        <h3>10. Simple Grading System</h3>
        <?php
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
        echo "Average: " . round($average, 2) . " | Grade: $grade";
        ?>
    </div>
    <div class="exercise" id="exercise11">
        <h3>11. Currency Converter</h3>
        <?php
        $php_amount = 1000;
        $usd_rate = 0.018;
        $eur_rate = 0.016;
        $jpy_rate = 2.65;
        echo "$php_amount PHP = " . ($php_amount * $usd_rate) . " USD<br>";
        echo "$php_amount PHP = " . ($php_amount * $eur_rate) . " EUR<br>";
        echo "$php_amount PHP = " . ($php_amount * $jpy_rate) . " JPY";
        ?>
    </div>
    <div class="exercise" id="exercise12">
        <h3>12. Travel Cost Estimator</h3>
        <?php
        $distance = 150; // km
        $fuel_consumption = 15; // km per liter
        $fuel_price = 65; // per liter
        $fuel_needed = $distance / $fuel_consumption;
        $travel_cost = $fuel_needed * $fuel_price;
        echo "Estimated Travel Cost: " . round($travel_cost, 2) . " PHP";
        ?>
    </div>
</div>


</body>
</html>
