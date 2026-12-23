<?php
require_once('dbConfig.php');

// ตรวจสอบว่ามีการส่ง id หรือไม่
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // ดึงข้อมูลไฟล์ภาพจากฐานข้อมูล
    $query = $db->prepare('SELECT file_name FROM images WHERE id = ?');
    $query->bind_param('i', $id);
    $query->execute();
    $query->store_result();
    $query->bind_result($file_name);
    
    if ($query->num_rows > 0) {
        $query->fetch();
        // แสดงข้อมูลภาพ
        header("Content-Type: image/jpeg");
        echo $file_name;
    } else {
        echo "Image not found!";
    }
    $query->close();
} else {
    echo "No ID specified!";
}
?>
