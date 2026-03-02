<?php
$income = 15000000; // Thu nhập (VNĐ)

if ($income <= 10000000) {
    $taxRate = 0.05;
} elseif ($income <= 20000000) {
    $taxRate = 0.10;
} else {
    $taxRate = 0.20;
}

$thue = $income * $taxRate;
$thu_nhap = $income - $thue;

echo "Thuế phải nộp là: $thue VNĐ <br>";
echo "Thu nhập ròng sau khi trừ thuế là: $thu_nhap VNĐ";
?>