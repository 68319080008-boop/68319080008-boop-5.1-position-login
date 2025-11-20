<?php
session_start();
if(empty($_SESSION['mem_id'])) {
    echo "<script>
                    window.location.href='login.php';
          </script>";
    exit();
}
?>