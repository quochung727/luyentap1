<?php
$weight = 70;     // kg
$height = 1.75;   // m

$bmi = $weight / ($height * $height);

// Phân loại BMI
if ($bmi < 18.5) {
    $xeploai = "Thiếu cân";
} elseif ($bmi < 24.9) {
    $xeploai = "Bình thường";
} elseif ($bmi < 29.9) {
    $xeploai = "Thừa cân";
} else {
    $xeploai = "Béo phì";
}

echo "Chỉ số BMI của bạn là: " . round($bmi, 2) . "<br>";
echo "Xếp loại: $xeploai";
?>