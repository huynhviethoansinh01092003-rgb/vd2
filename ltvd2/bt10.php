<?php
function tachChuoi($chuoi, $kyTuPhanCach) {
    return explode($kyTuPhanCach, $chuoi);
}

$data = "cam,quýt,mít,dừa";
$mang = tachChuoi($data, ",");

echo "Mảng sau khi tách: ";
print_r($mang);
?>
