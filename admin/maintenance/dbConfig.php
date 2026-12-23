<?php
$servername = "localhost"; // ชื่อเซิร์ฟเวอร์ของฐานข้อมูล
$username = "root"; // ชื่อผู้ใช้ฐานข้อมูล
$password = ""; // รหัสผ่านของผู้ใช้ฐานข้อมูล
$dbname = "bpsms_db"; // ชื่อฐานข้อมูล

// Create connection
$db = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}
?>




