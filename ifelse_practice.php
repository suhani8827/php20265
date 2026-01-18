<?php

$salary = 35000;
$experience = 4; // years
$performance = "good";

$bonus = 0;
$status = "";

if ($salary < 20000) {

    if ($experience < 2) {
        $bonus = 0;
        $status = "Junior Employee - No Bonus";
    } else {
        $bonus = $salary * 0.05;
        $status = "Junior Employee - 5% Bonus";
    }

} elseif ($salary >= 20000 && $salary <= 40000) {

    if ($experience >= 5 && $performance == "excellent") {
        $bonus = $salary * 0.15;
        $status = "Mid-Level Employee - 15% Bonus";
    } elseif ($experience >= 3) {
        $bonus = $salary * 0.10;
        $status = "Mid-Level Employee - 10% Bonus";
    } else {
        $bonus = $salary * 0.05;
        $status = "Mid-Level Employee - 5% Bonus";
    }

} else {

    if ($performance == "excellent") {
        $bonus = $salary * 0.20;
        $status = "Senior Employee - 20% Bonus";
    } elseif ($performance == "good") {
        $bonus = $salary * 0.15;
        $status = "Senior Employee - 15% Bonus";
    } else {
        $bonus = $salary * 0.10;
        $status = "Senior Employee - 10% Bonus";
    }

}

echo "Salary: ₹" . $salary . "<br>";
echo "Experience: " . $experience . " years<br>";
echo "Performance: " . ucfirst($performance) . "<br>";
echo "Bonus: ₹" . $bonus . "<br>";
echo "Status: " . $status;

?>
