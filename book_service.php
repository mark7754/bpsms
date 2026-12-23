<?php
// เชื่อมต่อกับฐานข้อมูล MySQL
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

// ตรวจสอบว่าฟอร์มถูกส่งหรือไม่
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];

    // เพิ่มข้อมูลลงในฐานข้อมูล
    $sql = "INSERT INTO bookings (name, email, booking_date, booking_time) 
            VALUES ('$name', '$email', '$booking_date', '$booking_time')";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success text-center'>จองวันเรียบร้อย!</div>";
        header("Location: index.php");
    } else {
        echo "<div class='alert alert-danger text-center'>Error: " . $sql . "<br>" . $conn->error . "</div>";
    }

    // ปิดการเชื่อมต่อ
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking System</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .booking-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-top: 50px;
        }
        .btn-custom {
            background-color: #3498db;
            color: white;
            border-radius: 50px;
            transition: background-color 0.3s ease;
        }
        .btn-custom:hover {
            background-color: #2980b9;
        }
        .btn-backhome {
            background-color: #2ecc71;
            color: white;
            border-radius: 50px;
            transition: background-color 0.3s ease;
            margin-top: 15px;
        }
        .btn-backhome:hover {
            background-color: #27ae60;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 booking-container">
                <h2 class="text-center mb-4">จองวัน</h2>
                <form action="" method="POST">
                    <div class="form-group">
                        <label for="name">ชื่อผู้จอง:</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="กรอกชื่อของคุณ" required>
                    </div>
                    <div class="form-group">
                        <label for="email">อีเมล:</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="example@email.com" required>
                    </div>
                    <div class="form-group">
                        <label for="booking_date">วันที่จอง:</label>
                        <input type="date" class="form-control" id="booking_date" name="booking_date" required>
                    </div>
                    <div class="form-group">
                        <label for="booking_time">เวลาที่จอง:</label>
                        <input type="time" class="form-control" id="booking_time" name="booking_time" required>
                    </div>
                    <button type="submit" class="btn btn-custom btn-block">จองวัน</button>
                </form>
                <a href="http://localhost/bpsms/?p=services" class="btn btn-backhome btn-sm mt-3">กลับสู่หน้าหลัก</a>
            </div>
        </div>
    </div>
</body>
</html>