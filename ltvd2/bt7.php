<?php
function demSoTu($chuoi) {
    return str_word_count($chuoi);
}

$text = "Hoc lap trinh PHP";
echo "Số từ trong chuỗi là: " . demSoTu($text);
?>
