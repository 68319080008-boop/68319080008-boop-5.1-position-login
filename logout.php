<?php
session_start();

// ลบ session ทั้งหมด
session_unset();
session_destroy();

// ส่งกลับไปหน้าล็อกอิน
header('Location: login.php');
exit();
?>