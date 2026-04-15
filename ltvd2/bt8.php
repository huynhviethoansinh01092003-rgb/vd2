<?php
function chuyenDoiInHoa($chuoi) {
    // mb_strtoupper giúp hỗ trợ cả chữ có dấu tiếng Việt
    return mb_strtoupper($chuoi, 'UTF-8');
}

echo chuyenDoiInHoa("xin chào cộng đồng github");
?>
