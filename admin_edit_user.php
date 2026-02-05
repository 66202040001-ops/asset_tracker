<?php
include 'header.php';

// 1. เช็คสิทธิ์ Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    echo "<script>window.location.href='dashboard.php';</script>";
    exit();
}

// 2. ดึงข้อมูลผู้ใช้เก่ามาแสดง
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM users WHERE id = $id";
    $result = $conn->query($sql);
    $user = $result->fetch_assoc();

    if (!$user) {
        echo "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded'>ไม่พบข้อมูลผู้ใช้</div>";
        exit();
    }
}

// 3. บันทึกการแก้ไข
if (isset($_POST['update_user'])) {
    $fullname = $_POST['fullname'];
    $new_password = $_POST['password'];
    $role = $_POST['role']; // สามารถปรับสถานะ Admin/User ได้ด้วย

    // อัปเดตข้อมูลพื้นฐาน
    $update_sql = "UPDATE users SET fullname = '$fullname', role = '$role' WHERE id = $id";
    $conn->query($update_sql);

    // ถ้ามีการกรอกรหัสผ่านใหม่ ให้เปลี่ยนด้วย (ถ้าปล่อยว่าง จะไม่เปลี่ยน)
    if (!empty($new_password)) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET password = '$hashed_password' WHERE id = $id");
    }

    echo "<script>alert('แก้ไขข้อมูลเรียบร้อยแล้ว'); window.location='admin_users.php';</script>";
}
?>

<div class="flex justify-center mt-12">
    <div class="w-full max-w-2xl">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="bg-yellow-500 text-gray-900 px-6 py-4">
                <h5 class="text-xl font-bold">แก้ไขข้อมูล: <?php echo $user['username']; ?></h5>
            </div>
            <div class="p-6">
                <form method="post">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2">Username</label>
                        <input type="text" class="w-full px-4 py-2 bg-gray-100 border border-gray-300 rounded-lg" value="<?php echo $user['username']; ?>" disabled readonly>
                        <small class="text-gray-500 text-sm">Username ไม่สามารถเปลี่ยนได้</small>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2">ชื่อ-นามสกุล</label>
                        <input type="text" name="fullname" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" value="<?php echo $user['fullname']; ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2">สถานะ (Role)</label>
                        <select name="role" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="user" <?php if($user['role']=='user') echo 'selected'; ?>>User (ผู้ใช้ทั่วไป)</option>
                            <option value="admin" <?php if($user['role']=='admin') echo 'selected'; ?>>Admin (ผู้ดูแลระบบ)</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-red-600 text-sm font-medium mb-2">ตั้งรหัสผ่านใหม่ **</label>
                        <input type="text" name="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="ปล่อยว่างไว้ถ้าไม่ต้องการเปลี่ยนรหัส">
                        <small class="text-gray-500 text-sm">ถ้ากรอกช่องนี้ รหัสผ่านจะถูกเปลี่ยนทันที</small>
                    </div>

                    <div class="flex justify-between">
                        <a href="admin_users.php" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg transition duration-200">ยกเลิก</a>
                        <button type="submit" name="update_user" class="bg-primary hover:bg-primary-dark text-white font-medium py-2 px-4 rounded-lg transition duration-200">บันทึกการเปลี่ยนแปลง</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>