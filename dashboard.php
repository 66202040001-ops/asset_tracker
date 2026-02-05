<?php
include 'header.php'; // Includes db.php, session_start, html head, etc.
if (!isset($_SESSION['user_id'])) { 
    echo "<script>window.location.href='login.php';</script>"; 
    exit(); 
}

// Query นับจำนวน asset
$asset_count = $conn->query("SELECT COUNT(*) as total FROM assets")->fetch_assoc()['total'];
// Query นับ user (ถ้าเป็น admin)
$user_count = ($_SESSION['role']=='admin') ? $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'] : 0;

// Get current user login count
$my_login_count = $conn->query("SELECT login_count FROM users WHERE id = " . $_SESSION['user_id'])->fetch_assoc()['login_count'];
?>

<style>
/* Animated gradient cards */
.card-gradient-purple {
    background: linear-gradient(135deg, #8f4696 0%, #a855f7 100%);
}
.card-gradient-green {
    background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
}
.card-gradient-blue {
    background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);
}
/* Floating animation */
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}
.float-animation {
    animation: float 3s ease-in-out infinite;
}
</style>

<div class="animate-fade-in">
    <!-- Welcome Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold bg-gradient-to-r from-primary to-primary-light bg-clip-text text-transparent mb-2">
            Dashboard
        </h1>
        <p class="text-gray-600 dark:text-gray-300">ยินดีต้อนรับ, <span class="font-semibold text-primary dark:text-primary-light"><?php echo $_SESSION['fullname']; ?></span></p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <!-- Assets Card -->
        <div class="group hover-lift animate-slide-up" style="animation-delay: 0.1s;">
            <div class="card-gradient-purple rounded-2xl shadow-xl p-6 text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 opacity-10 transform translate-x-4 -translate-y-4">
                    <i class="fas fa-cubes text-9xl"></i>
                </div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                            <i class="fas fa-cubes text-2xl"></i>
                        </div>
                        <div class="text-right">
                            <p class="text-purple-100 text-sm font-medium uppercase tracking-wide">จำนวนครุภัณฑ์</p>
                            <h3 class="text-4xl font-bold mt-1"><?php echo $asset_count; ?></h3>
                            <p class="text-purple-100 text-xs mt-1">ชิ้น</p>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-white/20">
                        <a href="manage_assets.php" class="flex items-center justify-between text-white hover:text-purple-100 transition-colors group">
                            <span class="text-sm font-medium">จัดการครุภัณฑ์</span>
                            <i class="fas fa-arrow-right transform group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <?php if($_SESSION['role'] == 'admin'): ?>
        <!-- Users Card -->
        <div class="group hover-lift animate-slide-up" style="animation-delay: 0.2s;">
            <div class="card-gradient-green rounded-2xl shadow-xl p-6 text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 opacity-10 transform translate-x-4 -translate-y-4">
                    <i class="fas fa-users text-9xl"></i>
                </div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                            <i class="fas fa-users text-2xl"></i>
                        </div>
                        <div class="text-right">
                            <p class="text-green-100 text-sm font-medium uppercase tracking-wide">ผู้ใช้งาน</p>
                            <h3 class="text-4xl font-bold mt-1"><?php echo $user_count; ?></h3>
                            <p class="text-green-100 text-xs mt-1">คน</p>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-white/20">
                        <a href="admin_users.php" class="flex items-center justify-between text-white hover:text-green-100 transition-colors group">
                            <span class="text-sm font-medium">จัดการผู้ใช้</span>
                            <i class="fas fa-arrow-right transform group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Login Count Card -->
        <div class="group hover-lift animate-slide-up" style="animation-delay: 0.3s;">
            <div class="card-gradient-blue rounded-2xl shadow-xl p-6 text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 opacity-10 transform translate-x-4 -translate-y-4">
                    <i class="fas fa-history text-9xl"></i>
                </div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                            <i class="fas fa-history text-2xl"></i>
                        </div>
                        <div class="text-right">
                            <p class="text-blue-100 text-sm font-medium uppercase tracking-wide">การเข้าใช้งาน</p>
                            <h3 class="text-4xl font-bold mt-1"><?php echo $my_login_count; ?></h3>
                            <p class="text-blue-100 text-xs mt-1">ครั้ง</p>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-white/20">
                        <div class="flex items-center justify-between text-white">
                            <span class="text-sm font-medium">ประวัติของคุณ</span>
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Welcome Card -->
    <div class="animate-slide-up" style="animation-delay: 0.4s;">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden hover-lift border border-transparent dark:border-gray-700">
            <div class="bg-gradient-to-r from-purple-500 to-pink-500 px-6 py-4">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-white/20 rounded-lg backdrop-blur-sm">
                        <i class="fas fa-hand-sparkles text-white text-xl"></i>
                    </div>
                    <h6 class="text-xl font-bold text-white">ยินดีต้อนรับสู่ระบบ</h6>
                </div>
            </div>
            <div class="p-8">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-400 to-pink-400 rounded-full flex items-center justify-center float-animation">
                            <i class="fas fa-user-circle text-white text-3xl"></i>
                        </div>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-2">
                            สวัสดี, <?php echo $_SESSION['fullname']; ?>! 
                            <span class="inline-block ml-2"></span>
                        </h3>
                        <p class="text-gray-600 dark:text-gray-300 leading-relaxed mb-4">
                            ยินดีต้อนรับเข้าสู่ระบบจัดการครุภัณฑ์ แผนกวิชาการโรงแรม 
                            คุณสามารถจัดการข้อมูลครุภัณฑ์ ค้นหา และตรวจสอบสถานะได้จากเมนูด้านบน
                        </p>
                        <div class="flex flex-wrap gap-3">
                            <a href="manage_assets.php" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-lg hover:shadow-lg transition-all duration-200 space-x-2">
                                <i class="fas fa-cubes"></i>
                                <span>จัดการครุภัณฑ์</span>
                            </a>
                            <a href="profile.php" class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors space-x-2">
                                <i class="fas fa-user-edit"></i>
                                <span>แก้ไขโปรไฟล์</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="mt-8 grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-md hover:shadow-lg transition-shadow border border-transparent dark:border-gray-700">
            <div class="flex items-center space-x-3">
                <div class="p-2 bg-purple-100 dark:bg-purple-900/30 rounded-lg">
                    <i class="fas fa-clock text-purple-600 dark:text-purple-400"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">เวลาปัจจุบัน</p>
                    <p class="text-sm font-semibold text-gray-800 dark:text-gray-200" id="current-time"></p>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-md hover:shadow-lg transition-shadow border border-transparent dark:border-gray-700">
            <div class="flex items-center space-x-3">
                <div class="p-2 bg-green-100 dark:bg-green-900/30 rounded-lg">
                    <i class="fas fa-check-circle text-green-600 dark:text-green-400"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">สถานะระบบ</p>
                    <p class="text-sm font-semibold text-green-600 dark:text-green-400">ออนไลน์</p>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-md hover:shadow-lg transition-shadow border border-transparent dark:border-gray-700">
            <div class="flex items-center space-x-3">
                <div class="p-2 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
                    <i class="fas fa-user-tag text-blue-600 dark:text-blue-400"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">บทบาท</p>
                    <p class="text-sm font-semibold text-gray-800 dark:text-gray-200"><?php echo $_SESSION['role'] == 'admin' ? 'ผู้ดูแลระบบ' : 'ผู้ใช้งาน'; ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-md hover:shadow-lg transition-shadow border border-transparent dark:border-gray-700">
            <div class="flex items-center space-x-3">
                <div class="p-2 bg-pink-100 dark:bg-pink-900/30 rounded-lg">
                    <i class="fas fa-calendar-day text-pink-600 dark:text-pink-400"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">วันนี้</p>
                    <p class="text-sm font-semibold text-gray-800 dark:text-gray-200" id="current-date"></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Update time and date
function updateDateTime() {
    const now = new Date();
    const timeStr = now.toLocaleTimeString('th-TH', { hour: '2-digit', minute: '2-digit' });
    const dateStr = now.toLocaleDateString('th-TH', { day: 'numeric', month: 'short' });
    
    document.getElementById('current-time').textContent = timeStr;
    document.getElementById('current-date').textContent = dateStr;
}
updateDateTime();
setInterval(updateDateTime, 1000);
</script>

<?php include 'footer.php'; ?>