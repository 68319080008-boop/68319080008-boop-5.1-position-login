<?php
session_start();

// ตรวจสอบสิทธิ์การเข้าถึง
if (!isset($_SESSION['mem_id'])) {
    echo '<script>alert("กรุณาล็อกอินก่อนครับ"); window.location.href = "login.php";</script>';
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>โปรไฟล์ผู้ใช้</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #6f42c1;
            --primary-dark: #5a32a3;
            --primary-light: #8c68d0;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }

        .profile-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .profile-header {
            background: linear-gradient(to right, var(--primary-dark), var(--primary-color));
            color: white;
            padding: 30px;
            text-align: center;
        }

        .profile-body {
            padding: 30px;
        }

        .btn-logout {
            background: #dc3545;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-logout:hover {
            background: #c82333;
            color: white;
        }

        /* สไตล์ Navbar ที่ปรับปรุงแล้ว */
        .navbar-custom {
            background: linear-gradient(to right, var(--primary-dark), var(--primary-color)) !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-custom .navbar-brand,
        .navbar-custom .nav-link,
        .navbar-custom .navbar-toggler-icon {
            color: white !important;
        }

        .navbar-custom .nav-link:hover,
        .navbar-custom .navbar-brand:hover {
            color: #e0e0e0 !important;
        }

        .navbar-custom .dropdown-menu {
            background-color: white;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .navbar-custom .dropdown-item:hover {
            background-color: var(--primary-light);
            color: white;
        }

        .navbar-custom .navbar-toggler {
            border-color: rgba(255, 255, 255, 0.5);
        }

        .navbar-custom .navbar-toggler:focus {
            box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.5);
        }
    </style>
</head>

<body>
    <!-- Navbar ที่ปรับสีแล้ว -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fas fa-user-circle me-2"></i>ระบบสมาชิก
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">
                            <i class="fas fa-home me-1"></i>หน้าแรก
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-info-circle me-1"></i>เกี่ยวกับเรา
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="fas fa-th-large me-1"></i>เมนู
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-1"></i>การตั้งค่า</a></li>
                            <li><a class="dropdown-item" href="#"><i
                                        class="fas fa-history me-1"></i>ประวัติการใช้งาน</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#"><i
                                        class="fas fa-question-circle me-1"></i>ช่วยเหลือ</a></li>
                        </ul>
                    </li>
                </ul>

                <!-- ส่วนแสดงชื่อผู้ใช้ทางขวา -->
                <div class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                    <!-- แสดงชื่อผู้ใช้ -->
                    <div class="nav-item">
                        <span class="nav-link">
                            <i
                                class="fas fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['fullname'] ?? 'Jatupong Puangtai'); ?>
                        </span>
                    </div>

                    <!-- ปุ่มออกจากระบบแบบ Bootstrap -->
                    <div class="nav-item ms-2">
                        <a class="btn btn-outline-danger btn-sm" href="logout.php" onclick="return confirm('คุณต้องการออกจากระบบจริงหรือไม่?')">
                            <i class="fas fa-sign-out-alt me-1"></i>ออกจากระบบ
                        </a>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </nav>

    <div class="profile-container mt-4">
        <div class="profile-header">
            <h1><i class="fas fa-user-circle me-2"></i>โปรไฟล์ผู้ใช้</h1>
        </div>
        <div class="profile-body">
            <div class="row">
                <div class="col-md-8">
                    <h2>สวัสดีคุณ, <?php echo htmlspecialchars($_SESSION['fullname']); ?></h2>
                    <p><strong>ชื่อผู้ใช้:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
                    <p><strong>อีเมล:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?></p>
                    <p><strong>รหัสสมาชิก:</strong> <?php echo htmlspecialchars($_SESSION['mem_id']); ?></p>
                </div>
            </div>
            <hr>
            <a href="logout.php" class="btn-logout">
                <i class="fas fa-sign-out-alt me-1"></i>ออกจากระบบ
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>

</html>