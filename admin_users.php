<?php
include 'header.php';

// 1. ระบบรักษาความปลอดภัย: เช็คว่าเป็น Admin เท่านั้น
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    echo "<script>alert('คุณไม่มีสิทธิ์เข้าถึงหน้านี้'); window.location='dashboard.php';</script>";
    exit();
}

// 2. ฟังก์ชันเพิ่มผู้ใช้ใหม่ (Add User)
if (isset($_POST['add_user'])) {
    $username = $_POST['username'];
    $fullname = $_POST['fullname'];
    $password = $_POST['password'];
    $role = 'user'; // ค่าเริ่มต้นให้เป็น user ทั่วไป

    // เช็คว่า Username ซ้ำไหม
    $check = $conn->query("SELECT * FROM users WHERE username = '$username'");
    if ($check->num_rows > 0) {
        $error = "Username นี้มีคนใช้แล้ว เปลี่ยนใหม่นะครับ";
    } else {
        // เข้ารหัสผ่านเพื่อความปลอดภัย
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO users (username, password, fullname, role) VALUES ('$username', '$hashed_password', '$fullname', '$role')";
        
        if ($conn->query($sql)) {
            $success = "เพิ่มผู้ใช้สำเร็จ!";
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}

// 3. ฟังก์ชันลบผู้ใช้ (Delete)
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // ป้องกันไม่ให้แอดมินลบตัวเอง
    if ($id == $_SESSION['user_id']) {
        echo "<script>alert('คุณไม่สามารถลบบัญชีตัวเองได้'); window.location='admin_users.php';</script>";
    } else {
        $conn->query("DELETE FROM users WHERE id = $id");
        echo "<script>window.location.href='admin_users.php';</script>";
    }
}
?>

<div class="animate-fade-in">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent mb-2">
            <i class="fas fa-users-cog mr-2"></i>
            จัดการผู้ใช้งาน
        </h1>
        <p class="text-gray-600">เพิ่ม แก้ไข และจัดการผู้ใช้งานในระบบ</p>
    </div>

    <!-- Alert Messages -->
    <?php if(isset($success)): ?>
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-6 py-4 rounded-xl mb-6 animate-slide-up shadow-lg">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-2xl mr-3"></i>
                <span class="font-medium"><?php echo $success; ?></span>
            </div>
        </div>
    <?php endif; ?>

    <?php if(isset($error)): ?>
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-6 py-4 rounded-xl mb-6 animate-slide-up shadow-lg">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle text-2xl mr-3"></i>
                <span class="font-medium"><?php echo $error; ?></span>
            </div>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Add User Form -->
        <div class="lg:col-span-1 animate-slide-up" style="animation-delay: 0.1s;">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover-lift border border-purple-100">
                <div class="bg-gradient-to-r from-green-500 to-emerald-500 px-6 py-4">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-white/20 rounded-lg backdrop-blur-sm">
                            <i class="fas fa-user-plus text-white text-xl"></i>
                        </div>
                        <h6 class="text-xl font-bold text-white">เพิ่มผู้ใช้ใหม่</h6>
                    </div>
                </div>
                <div class="p-6">
                    <form method="post" class="space-y-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2">
                                <i class="fas fa-user mr-1 text-green-500"></i>
                                Username (Login)
                            </label>
                            <input type="text" name="username" 
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-100 transition-all" 
                                   required autocomplete="off" placeholder="username">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2">
                                <i class="fas fa-id-card mr-1 text-green-500"></i>
                                ชื่อ-นามสกุลจริง
                            </label>
                            <input type="text" name="fullname" 
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-100 transition-all" 
                                   required placeholder="เช่น สมชาย ใจดี">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2">
                                <i class="fas fa-key mr-1 text-green-500"></i>
                                รหัสผ่านเริ่มต้น
                            </label>
                            <input type="text" name="password" 
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-100 transition-all" 
                                   required placeholder="password">
                        </div>
                        <button type="submit" name="add_user" 
                                class="w-full bg-gradient-to-r from-green-500 to-emerald-500 text-white font-bold py-3 px-6 rounded-xl hover:shadow-2xl transform hover:scale-[1.02] transition-all duration-200 flex items-center justify-center space-x-2">
                            <i class="fas fa-user-plus"></i>
                            <span>บันทึกข้อมูล</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Users Table -->
        <div class="lg:col-span-2 animate-slide-up" style="animation-delay: 0.2s;">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-purple-100">
                <div class="bg-gradient-to-r from-purple-500 to-pink-500 px-6 py-4">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-white/20 rounded-lg backdrop-blur-sm">
                            <i class="fas fa-users text-white text-xl"></i>
                        </div>
                        <h6 class="text-xl font-bold text-white">รายชื่อผู้ใช้งานทั้งหมด</h6>
                    </div>
                </div>
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="bg-gradient-to-r from-purple-50 to-pink-50">
                                    <th class="px-6 py-4 text-left text-xs font-bold text-purple-700 uppercase tracking-wider rounded-tl-xl">
                                        <i class="fas fa-user mr-1"></i>ชื่อ-นามสกุล
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-purple-700 uppercase tracking-wider">
                                        <i class="fas fa-at mr-1"></i>Username
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-purple-700 uppercase tracking-wider">
                                        <i class="fas fa-shield-alt mr-1"></i>สถานะ
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-purple-700 uppercase tracking-wider rounded-tr-xl">
                                        <i class="fas fa-cog mr-1"></i>จัดการ
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php
                                $result = $conn->query("SELECT * FROM users ORDER BY id DESC");
                                while ($row = $result->fetch_assoc()):
                                ?>
                                <tr class="hover:bg-gradient-to-r hover:from-purple-50 hover:to-pink-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-gradient-to-br from-purple-400 to-pink-400 rounded-full flex items-center justify-center text-white font-bold mr-3">
                                                <?php echo strtoupper(substr($row['fullname'], 0, 1)); ?>
                                            </div>
                                            <span class="text-sm font-medium text-gray-900"><?php echo $row['fullname']; ?></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        <i class="fas fa-user-circle text-purple-400 mr-1"></i>
                                        <?php echo $row['username']; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if($row['role'] == 'admin'): ?>
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-gradient-to-r from-red-500 to-pink-500 text-white shadow-md">
                                                <i class="fas fa-crown mr-1"></i>Admin
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                                <i class="fas fa-user mr-1"></i>User
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                        <a href="admin_edit_user.php?id=<?php echo $row['id']; ?>" 
                                           class="inline-flex items-center px-3 py-1.5 bg-gradient-to-r from-yellow-400 to-orange-400 text-white text-xs font-semibold rounded-lg hover:shadow-lg transition-all">
                                            <i class="fas fa-edit mr-1"></i>แก้ไข
                                        </a>
                                        
                                        <?php if($row['id'] != $_SESSION['user_id']): ?>
                                            <a href="admin_users.php?delete=<?php echo $row['id']; ?>" 
                                               class="inline-flex items-center px-3 py-1.5 bg-gradient-to-r from-red-500 to-pink-500 text-white text-xs font-semibold rounded-lg hover:shadow-lg transition-all" 
                                               onclick="return confirm('ยืนยันที่จะลบคุณ <?php echo $row['fullname']; ?> ออกจากระบบ?');">
                                                <i class="fas fa-trash mr-1"></i>ลบ
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>