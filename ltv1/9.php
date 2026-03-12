<?php
$income = 15000000;
if ($income <= 10000000) {
    $thue = $income * 0.05;
} elseif ($income <= 20000000) {
    $thue = $income * 0.1;
} else {
    $thue = $income * 0.2;
}
$thu_nhap_rong = $income - $thue;
echo "Thuế phải nộp là: " . number_format($thue) . " VNĐ <br>";
echo "Thu nhập ròng sau khi trừ thuế là: " . number_format($thu_nhap_rong) . " VNĐ";
?>
