<?php
function demKyTuXuatHien($chuoi, $kyTu) {
    return substr_count($chuoi, $kyTu);
}

$str = "banana";
$char = "a";
echo "Số lần xuất hiện của '$char' trong '$str' là: " . demKyTuXuatHien($str, $char);
?>
