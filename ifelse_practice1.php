<?php

$speed = 95;          // vehicle speed
$signalJump = true;   // true or false
$drunk = false;       // true or false

$fine = 0;
$status = "";

if ($speed <= 60 && !$signalJump && !$drunk) {

    $fine = 0;
    $status = "Safe Driving - No Fine";

} elseif ($speed > 60 && $speed <= 80 && !$signalJump && !$drunk) {

    $fine = 500;
    $status = "Speed Limit Crossed - Warning Issued";

} elseif ($speed > 80 && $speed <= 100 && !$drunk) {

    $fine = 2000;
    $status = "High Speed - License Warning";

} elseif ($signalJump && !$drunk) {

    $fine = 3000;
    $status = "Signal Jumped - Serious Violation";

} elseif ($drunk && $speed <= 80) {

    $fine = 5000;
    $status = "Drunk Driving - License Suspended";

} else {

    $fine = 10000;
    $status = "Drunk & Over-Speeding - License Cancelled";

}

echo "Speed: " . $speed . " km/h<br>";
echo "Signal Jumped: " . ($signalJump ? "Yes" : "No") . "<br>";
echo "Drunk Driving: " . ($drunk ? "Yes" : "No") . "<br>";
echo "Fine Amount: ₹" . $fine . "<br>";
echo "Status: " . $status;

?>
