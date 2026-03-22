<?php
$Mark = 60;

if ($Mark >= 80) {
    echo "Grade: High Distinction";
} elseif ($Mark >= 70) {
    echo "Grade: Distinction";
} elseif ($Mark >= 60) {
    echo "Grade: Credit";
} elseif ($Mark >= 50) {
    echo "Grade: Pass";
} else {
    echo "Grade: Fail";
}
?>


$DayNumber = 15;

if ($DayNumber >= 1 && $DayNumber <= 31) {
    $DayInWeek = ($DayNumber - 1) % 7;

    switch ($DayInWeek) {
        case 0:
            echo "Monday";
            break;
        case 1:
            echo "Tuesday";
            break;
        case 2:
            echo "Wednesday";
            break;
        case 3:
            echo "Thursday";
            break;
        case 4:
            echo "Friday";
            break;
        case 5:
            echo "Saturday";
            break;
        case 6:
            echo "Sunday";
            break;
    }
} else {
    echo "No such date";
}
?>


$Start = 15;
$End = 35;

for ($Count = $Start; $Count <= $End; $Count++) {
    echo $Count . "<br>";
}
?>


function Calculate($base, $height) {
    return 0.5 * $base * $height;
}

$base = 12;
$height = 8;

$Area = Calculate($base, $height);

echo $Area;
?>


$Number = 5;
$Factorial = 1;

for ($i = 1; $i <= $Number; $i++) {
    $Factorial *= $i;
}

echo $Factorial;
?>