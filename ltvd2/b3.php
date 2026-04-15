<?php
function daoNguocChuoi($chuoi) {
    $chuoi_dao_nguoc = strrev($chuoi);
    echo "Chuỗi đảo ngược của chuỗi [$chuoi] là: [$chuoi_dao_nguoc]";
}

daoNguocChuoi("GitHub");
?>
