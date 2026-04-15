<?php
function kiemTraNamNhuan($nam) {
    if (($nam % 400 == 0) || ($nam % 4 == 0 && $nam % 100 != 0)) {
        echo "$nam là năm nhuận.";
    } else {
        echo "$nam không phải là năm nhuận.";
    }
}

kiemTraNamNhuan(2024);
?>
