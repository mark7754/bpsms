<style>
    .btn-custom {
        border-radius: 25px;
        padding: 10px 20px;
        font-size: 18px;
        transition: background-color 0.3s, transform 0.2s;
    }

    .btn-custom:hover {
        background-color: #28a745; /* สีเมื่อ hover */
        transform: scale(1.05);
    }
</style>

<button class="btn btn-success btn-custom" onclick="window.location.href='http://localhost/bpsms/admin/'">
    <i class="fas fa-arrow-left"></i> กลับสู่หน้าแอดมิน
</button>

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

// ฟังก์ชันลบข้อมูลจากฐานข้อมูล
if (isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];
    $delete_sql = "DELETE FROM payments WHERE id = $delete_id";
    if ($conn->query($delete_sql) === TRUE) {
        echo "<div class='alert alert-success'>ลบข้อมูลสำเร็จ</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}

// ดึงข้อมูลทั้งหมดจากตาราง payments
$sql = "SELECT * FROM payments";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // เพิ่มการออกแบบด้วย CSS
    echo "<style>
            table {
                width: 100%;
                border-collapse: collapse;
                margin: 20px 0;
                font-size: 16px;
                text-align: left;
            }
            table th, table td {
                padding: 12px;
                border-bottom: 1px solid #ddd;
            }
            table th {
                background-color: #007bff;
                color: white;
            }
            table tr:hover {
                background-color: #f5f5f5;
            }
            table td a {
                color: #007bff;
                text-decoration: none;
            }
            table td a:hover {
                text-decoration: underline;
            }
            .btn-delete {
                background-color: #dc3545;
                color: white;
                border: none;
                padding: 5px 10px;
                cursor: pointer;
                border-radius: 5px;
            }
            .btn-delete:hover {
                background-color: #c82333;
            }
            .alert {
                padding: 10px;
                margin-bottom: 20px;
                border-radius: 5px;
            }
          </style>";
       
    // สร้างตารางเพื่อแสดงข้อมูล
    echo "<table>";
    echo "<tr>
            <th>ID</th>
            <th>บัญชีที่โอนเงิน</th>
            <th>วันที่ชำระเงิน</th>
            <th>เวลาที่ชำระเงิน</th>
            <th>จำนวนเงิน</th>
            <th>หลักฐานการโอน</th>
            <th>ชื่อผู้แจ้ง</th>
            <th>อีเมล</th>
            <th>เบอร์มือถือ</th>
            <th>ลบ</th>
          </tr>";

    // วนลูปแสดงข้อมูลในแต่ละแถว
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>"; 
        echo "<td>" . $row['account'] . "</td>";
        echo "<td>" . $row['payment_date'] . "</td>";
        echo "<td>" . $row['payment_time'] . "</td>";
        echo "<td>" . number_format($row['amount'], 2) . " บาท</td>";
        echo "<td><a href='" . $row['receipt'] . "' target='_blank'>ดูหลักฐาน</a></td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . $row['phone'] . "</td>";
        
        // ปุ่มลบ
        echo "<td>
                <form method='POST' action=''>
                    <input type='hidden' name='delete_id' value='" . $row['id'] . "'>
                    <button type='submit' class='btn-delete' onclick='return confirm(\"คุณต้องการลบข้อมูลนี้หรือไม่?\");'>ลบ</button>
                </form>
              </td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<div class='alert alert-warning'>ไม่มีข้อมูลการชำระเงิน</div>";
}

// ปิดการเชื่อมต่อ
$conn->close();
?>