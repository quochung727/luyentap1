<?php
$num1 = 50;
$num2 = 30;

$lonHon = $num1 > $num2;
$bangNhau = $num1 == $num2;
$khacNhau = $num1 != $num2;

echo "num1 > num2: " . ($lonHon ? "true" : "false") . "<br>";
echo "num1 == num2: " . ($bangNhau ? "true" : "false") . "<br>";
echo "num1 != num2: " . ($khacNhau ? "true" : "false");
?>