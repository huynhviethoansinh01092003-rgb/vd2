<?php
function kiemTraChanLe($n) {
    $loai = ($n % 2 == 0) ? "chẵn" : "lẻ";
    echo "Số $n là số $loai.";
}

kiemTraChanLe(15);
?>
