<?php

include_once '../config/database.php';

function dapatkan_notifikasi_aktif($conn, $id_user) {
    $id = filter_var($id_user, FILTER_VALIDATE_INT);
    $query = "SELECT * FROM notifikasi WHERE id_user = $id ORDER BY id_notifikasi DESC LIMIT 5";
    return mysqli_query($conn, $query);
}

function bersihkan_input_xss($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}
?>