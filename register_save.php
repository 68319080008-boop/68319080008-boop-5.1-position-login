<?php
include_once 'connect.php';

// รับค่าจากฟอร์ม
$username = $_POST['username'];
$email = $_POST['email'];
$fullname = $_POST['fullname'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

// ตรวจสอบว่ากรอกข้อมูลครบถ้วน
if (empty($username) || empty($email) || empty($fullname) || empty($password) || empty($confirm_password)) {
    echo '<script>alert("กรุณากรอกข้อมูลให้ครบถ้วน"); window.history.back();</script>';
    exit();
}

// ตรวจสอบว่ารหัสผ่านตรงกัน
if ($password != $confirm_password) {
    echo '<script>alert("รหัสผ่านไม่ตรงกัน"); window.history.back();</script>';
    exit();
}

// Hash รหัสผ่าน
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// ใช้ Prepared Statements เพื่อป้องกัน SQL Injection
$sql = "INSERT INTO member (username, email, fullname, password) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($con, $sql);

if ($stmt) {
    // ผูกค่าพารามิเตอร์ (s = string)
    mysqli_stmt_bind_param($stmt, "ssss", $username, $email, $fullname, $hashed_password);

    // สั่งทำงาน
    if (mysqli_stmt_execute($stmt)) {
        echo '<script>alert("สมัครสมาชิกสำเร็จ"); window.location.href = "login.php";</script>';
    } else {
        // ตรวจสอบว่าชื่อผู้ใช้หรืออีเมลซ้ำหรือไม่
        if (mysqli_errno($con) == 1062) {
            echo '<script>alert("ชื่อผู้ใช้หรืออีเมลนี้มีอยู่แล้วในระบบ"); window.history.back();</script>';
        } else {
            echo '<script>alert("เกิดข้อผิดพลาดในการสมัครสมาชิก"); window.history.back();</script>';
        }
    }

    mysqli_stmt_close($stmt);
} else {
    echo '<script>alert("เกิดข้อผิดพลาดในการเตรียมคำสั่ง SQL"); window.history.back();</script>';
}

mysqli_close($con);