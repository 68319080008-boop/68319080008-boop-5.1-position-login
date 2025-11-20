<?php
session_start();
include_once 'connect.php';

$username = $_POST['username'];
$password = $_POST['password'];

// ใช้ Prepared Statements
$sql = "SELECT * FROM member WHERE username = ?";
$stmt = mysqli_prepare($con, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        // พบผู้ใช้ (ด้วยชื่อผู้ใช้)

        // ✅ ย้ายการตรวจสอบความยาวรหัสผ่านมาที่นี่
        if (strlen($password) < 6) {
            echo '<script>alert("รหัสผ่านต้องมีความยาวอย่างน้อย 6 ตัวอักษร"); window.history.back();</script>';
            exit();
        }

        // ตรวจสอบรหัสผ่านด้วย password_verify
        if (password_verify($password, $row['password'])) {
            // รหัสผ่านถูกต้อง
            // เก็บข้อมูลผู้ใช้ลง Session
            $_SESSION['mem_id'] = $row['mem_id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['fullname'] = $row['fullname'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['position'] = $row['position']; // เก็บ position ใน session ด้วย

            // ส่งผู้ใช้ไปหน้าที่เหมาะสมตามบทบาท
            if ($row['position'] == 'admin') {
                echo '<script>alert("ล็อกอินสำเร็จในฐานะผู้ดูแลระบบ"); window.location.href = "admin/";</script>';
            } elseif ($row['position'] == 'user') {
                echo '<script>alert("ล็อกอินสำเร็จ"); window.location.href = "profile.php";</script>';
            } else {
                // ถ้ามีบทบาทอื่นๆ
                echo '<script>alert("ล็อกอินสำเร็จ"); window.location.href = "profile.php";</script>';
            }
        } else {
            // รหัสผ่านผิด
            echo '<script>alert("รหัสผ่านไม่ถูกต้อง"); window.history.back();</script>';
        }
    } else {
        // ไม่พบชื่อผู้ใช้นี้ในระบบ
        echo '<script>alert("ไม่พบชื่อผู้ใช้นี้ในระบบ"); window.history.back();</script>';
    }

    mysqli_stmt_close($stmt);
} else {
    echo '<script>alert("เกิดข้อผิดพลาดในการล็อกอิน"); window.history.back();</script>';
}

mysqli_close($con);
