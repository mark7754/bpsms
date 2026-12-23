<?php
// การเชื่อมต่อกับฐานข้อมูล MySQL
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bpsms_db";

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// รับข้อมูลจากฟอร์ม
$account = $_POST['account'];
$payment_date = $_POST['payment_date'];
$payment_time = $_POST['payment_time'];
$amount = $_POST['amount'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];

// อัปโหลดไฟล์หลักฐานการโอน
$target_dir = "uploads/";
$receipt_file = $target_dir . basename($_FILES["receipt"]["name"]);
move_uploaded_file($_FILES["receipt"]["tmp_name"], $receipt_file);

// เพิ่มข้อมูลลงในฐานข้อมูล
$sql = "INSERT INTO payments (account, payment_date, payment_time, amount, receipt, name, email, phone)
VALUES ('$account', '$payment_date', '$payment_time', '$amount', '$receipt_file', '$name', '$email', '$phone')";

if ($conn->query($sql) === TRUE) {
    echo "ชำระเงินเรียบร้อย";
    header("location: http://localhost/bpsms/?p=payment");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// ปิดการเชื่อมต่อ
$conn->close();
?>