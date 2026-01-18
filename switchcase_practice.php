<?php

$item = 6; // Change this value from 1 to 7

switch ($item) {
    case 1:
        echo "You selected Pizza.<br>";
        echo "Price: ₹250";
        break;

    case 2:
        echo "You selected Burger.<br>";
        echo "Price: ₹150";
        break;

    case 3:
        echo "You selected Pasta.<br>";
        echo "Price: ₹200";
        break;

    case 4:
        echo "You selected Sandwich.<br>";
        echo "Price: ₹120";
        break;

    case 5:
        echo "You selected Fries.<br>";
        echo "Price: ₹100";
        break;

    case 6:
        echo "You selected Coffee.<br>";
        echo "Price: ₹80";
        break;

    case 7:
        echo "You selected Ice Cream.<br>";
        echo "Price: ₹90";
        break;

    default:
        echo "Invalid item selected!";
}

?>
