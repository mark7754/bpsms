<!DOCTYPE html>
<html lang="en">
<head><br>
<br>
<br>

<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แจ้งชำระเงิน</title>
    <style>
      
       
        h2 {
            text-align: center; /* จัดข้อความกลาง */
            color: #333; /* สีข้อความ */
            margin-bottom: 20px; /* ระยะห่างด้านล่าง */
        }
        .form-group {
            margin-bottom: 15px; /* ระยะห่างระหว่างฟิลด์ */
        }
      
        .form-group input {
            width: 100%; /* ฟิลด์กรอกข้อมูล */
            padding: 10px; 
            border: 1px solid #ccc; /* ขอบเบา */
            border-radius: 4px; 
            box-sizing: border-box; /* ใช้สำหรับการจัดการขนาด */
            background-color: #f9f9f9; /* สีพื้นหลังของฟิลด์กรอก */
        }
        input[type="submit"] {
            background-color: #28a745; /* สีพื้นหลังปุ่ม */
            color: white; /* สีข้อความในปุ่ม */
            border: none; /* ไม่มีขอบ */
            border-radius: 4px; 
            cursor: pointer; 
            padding: 10px; 
            font-size: 16px; /* ขนาดฟอนต์ */
            width: 100%; /* ให้ปุ่มเต็มความกว้าง */
        }
        
        .responsive-img {
            width: 50%; /* เปลี่ยนขนาดรูปภาพเป็น 50% ของพื้นที่ */
            height: auto; /* คงอัตราส่วนของรูปภาพ */
            display: block; /* จัดให้เป็นบล็อก */
            margin: 0 auto; /* จัดให้อยู่กลาง */
        }

        .font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 300px; /* ความกว้างของฟอร์ม */
        }
        .form-group {
            margin-bottom: 15px;
        }
        input[type="submit"] {
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            padding: 10px;
            width: 100px; /* กำหนดความกว้างของปุ่ม */
            margin: 0 auto; /* จัดกลาง */
            display: block; /* จัดให้เป็นบล็อก */
        }
        input[type="submit"]:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>แจ้งชำระเงิน</h2>
    <form action="process_payment.php" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="account">ธนาคารที่โอน :</label>
            <input type="text" id="account" name="account" required>
        </div>

        <div class="form-group">
            <label for="payment_date">วันที่ชำระเงิน :</label>
            <input type="date" id="payment_date" name="payment_date" required>
        </div>

        <div class="form-group">
            <label for="payment_time">เวลา(โดยประมาณ):</label>
            <input type="time" id="payment_time" name="payment_time" required>
        </div>

        <div class="form-group">
            <label for="amount">จำนวนเงิน :</label>
            <input type="number" id="amount" name="amount" required>
        </div>

        <div class="form-group">
            <label for="receipt">หลักฐานการโอน :</label>
            <input type="file" id="receipt" name="receipt" accept="image/*" required>
        </div>

        <h2>รายละเอียดผู้แจ้งชำระเงิน</h2>
        
        <div class="form-group">
            <label for="name">ชื่อผู้แจ้ง:</label>
            <input type="text" id="name" name="name" required>
        </div>

        <div class="form-group">
            <label for="email">อีเมล:</label>
            <input type="email" id="email" name="email">
        </div>

        <div class="form-group">
            <label for="phone">เบอร์มือถือ:</label>
            <input type="tel" id="phone" name="phone" pattern="[0-9]{10}" required>
        </div>

        <div class="form-group">
        <input type="submit" value="Submit">
        </div>
    </form>
</div>

<img src="img/648085ae-6d40-45ed-b435-de02228259ac.jfif" class="responsive-img" alt="Product Image">
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
