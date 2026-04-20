<?php
$a = 12;
$b = 3;
$c = 6;
$d = 2;

if ($b != 0)
    echo "1.Wynik równania a/b to " . ($a / $b) . "<br>";
else
    echo "1.Nie można wykonać dzielenia<br>";


if ($b != 0 && $d != 0)
    echo "2.Wynik równania a/b + c/d wynosi " . ($a/$b + $c/$d) . "<br>";
else
    echo "2.Nie można wykonać dzielenia<br>";


if (($b - 4) != 0)
    echo "3.Wynik równania (a+6)/(b-4) wynosi " . (($a+6)/($b-4)) . "<br>";
else
    echo "3.Nie można wykonać dzielenia<br>";


if ($a % 2 == 0)
    echo "4.Liczba $a jest parzysta<br>";
else
    echo "4.Liczba $a jest nieparzysta<br>";


if ($b != 0 && $a % $b == 0)
    echo "5.Liczba $a jest podzielna przez $b<br>";
else
    echo "5.Liczba $a nie jest podzielna przez $b<br>";

$g = 0;
if ($g > 0)
    echo "6.Liczba $g jest dodatnia<br>";
elseif ($g < 0)
    echo "6.Liczba $g jest ujemna<br>";
else
    echo "6.Liczba $g jest równa 0<br>";


if ($a >= $b && $a >= $c)
    echo "7.Największa to $a<br>";
elseif ($b >= $a && $b >= $c)
    echo "7.Największa to $b<br>";
else
    echo "7.Największa to $c<br>";


if ($a <= $b && $a <= $c)
{
    if ($b <= $c)
        echo "8.$a, $b, $c<br>";
    else
        echo "8.$a, $c, $b<br>";
}
elseif ($b <= $a && $b <= $c)
{
    if ($a <= $c)
        echo "8.$b, $a, $c<br>";
    else
        echo "8.$b, $c, $a<br>";
}
else
{
    if ($a <= $b)
        echo "8.Liczby rosnąco: $c, $a, $b<br>";
    else
        echo "8.Liczby rosnąco: $c, $b, $a<br>";
}


if ($a >= 18)
    echo "9.Pełnoletnia<br>";
else
    echo "9.Nie pełnoletnia<br>";


if ($a >= 65 && $a <= 90)
    echo "10.Znak jest wielką literą<br>";
elseif ($a >= 97 && $a <= 122)
    echo "10.Znak jest małą literą<br>";
elseif ($a >= 48 && $a <= 57)
    echo "10.Znak jest cyfrą<br>";
else
    echo "10.Znak jest innym znakiem<br>";


if (strlen($a) == 3 && $a == strrev($a))
    echo "11.Liczba $a jest palindromem<br>";
else
    echo "11.Liczba $a nie jest palindromem<br>";



if ($a >= 0 && $a <= 29)
    echo "13.Niedostateczny<br>";
elseif ($a <= 59)
    echo "13.Dopuszczający<br>";
elseif ($a <= 74)
    echo "13.Dostateczny<br>";
elseif ($a <= 89)
    echo "13.Dobry<br>";
elseif ($a <= 99)
    echo "13.Bardzo Dobry<br>";
elseif ($a == 100)
    echo "13.Celujący<br>";
?>