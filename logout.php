<?php
session_start();
session_destroy(); // ทำลาย Session ทั้งหมด
header("Location: login.php"); // ส่งกลับหน้า Login
exit();
?>