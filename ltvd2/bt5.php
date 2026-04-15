<?php
function kiemTraSoNguyenTo($n) {
    if ($n < 2) return false;
    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i == 0) return false;
    }
    return true;
}

$n = 17;
if (kiemTraSoNguyenTo($n)) {
    echo "$n là số nguyên tố.";
} else {
    echo "$n không phải là số nguyên tố.";
}
?>
