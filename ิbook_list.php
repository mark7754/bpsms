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

// ตรวจสอบว่ามีการส่งค่า delete_id มาหรือไม่
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    // ลบข้อมูลการจองตาม ID
    $delete_sql = "DELETE FROM bookings WHERE id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        echo "<div class='alert alert-success text-center'>ลบข้อมูลเรียบร้อย!</div>";
    } else {
        echo "<div class='alert alert-danger text-center'>เกิดข้อผิดพลาดในการลบข้อมูล: " . $stmt->error . "</div>";
    }
    $stmt->close();
}

// ดึงข้อมูลการจองทั้งหมดจากตาราง bookings
$sql = "SELECT * FROM bookings";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking List</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .table-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-top: 50px;
        }
        .btn-back {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <a href="http://localhost/bpsms/admin/" class="btn btn-success btn-back">กลับสู่หน้าหลัก</a>
        <div class="table-container">
            <h2 class="text-center mb-4">ข้อมูลการจองทั้งหมด</h2>
            <?php if ($result->num_rows > 0): ?>
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>ชื่อผู้จอง</th>
                            <th>อีเมล</th>
                            <th>วันที่จอง</th>
                            <th>เวลาที่จอง</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo $row['booking_date']; ?></td>
                                <td><?php echo $row['booking_time']; ?></td>
                                <td>
                                    <a href="?delete_id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('คุณแน่ใจหรือไม่ว่าจะลบข้อมูล?')">ลบ</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-warning text-center">ไม่มีข้อมูลการจอง</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

<?php
// ปิดการเชื่อมต่อ
$conn->close();
?>