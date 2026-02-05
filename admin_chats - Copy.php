<?php
include 'header.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "<script>window.location.href='login.php';</script>";
    exit();
}
?>

<div class="animate-fade-in">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent mb-2">
            <i class="fas fa-comments mr-2"></i>
            รายการแชทผู้ใช้งาน
        </h1>
        <p class="text-gray-600">จัดการและตอบกลับข้อความจากผู้ใช้งาน</p>
    </div>
    
    <!-- Chat List Container -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-purple-100">
        <!-- Header -->
        <div class="bg-gradient-to-r from-purple-500 to-pink-500 px-6 py-5 relative overflow-hidden">
            <div class="absolute inset-0 bg-white/10"></div>
            <div class="relative z-10 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-white/20 rounded-lg backdrop-blur-sm">
                        <i class="fas fa-inbox text-white text-xl"></i>
                    </div>
                    <h6 class="text-xl font-bold text-white">การสนทนาทั้งหมด</h6>
                </div>
                <div class="flex items-center space-x-2 text-white/90 text-sm">
                    <i class="fas fa-sync-alt"></i>
                    <span>อัพเดทอัตโนมัติ</span>
                </div>
            </div>
        </div>

        <!-- Chat List -->
        <div class="p-6">
            <div class="space-y-3">
                <?php
                // Get distinct users who have chats
                // Also get the latest message time
                $sql = "SELECT DISTINCT m.user_id, u.username, u.fullname, MAX(m.created_at) as last_msg 
                        FROM messages m 
                        JOIN users u ON m.user_id = u.id 
                        GROUP BY m.user_id 
                        ORDER BY last_msg DESC";
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                    $index = 0;
                    while($row = $result->fetch_assoc()) {
                        $initial = strtoupper(substr($row['fullname'], 0, 1));
                        echo '<a href="admin_chat_detail.php?user_id='.$row['user_id'].'" class="flex items-center justify-between p-5 bg-gradient-to-r from-white to-purple-50 hover:from-purple-50 hover:to-pink-50 border-2 border-purple-100 hover:border-purple-300 rounded-2xl transition-all duration-200 hover-lift animate-slide-up" style="animation-delay: '.($index * 0.05).'s;">';
                        
                        // Avatar and Info
                        echo '<div class="flex items-center space-x-4">';
                        echo '<div class="relative">';
                        echo '<div class="w-14 h-14 bg-gradient-to-br from-purple-400 to-pink-400 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-lg">';
                        echo $initial;
                        echo '</div>';
                        echo '<div class="absolute bottom-0 right-0 w-4 h-4 bg-green-400 border-2 border-white rounded-full"></div>';
                        echo '</div>';
                        
                        echo '<div>';
                        echo '<h5 class="text-lg font-bold text-gray-900 mb-1">'.$row['fullname'].'</h5>';
                        echo '<p class="text-sm text-gray-500"><i class="fas fa-user-circle mr-1"></i>'.$row['username'].'</p>';
                        echo '<p class="text-xs text-gray-400 mt-1"><i class="fas fa-clock mr-1"></i>ล่าสุด: '.$row['last_msg'].'</p>';
                        echo '</div>';
                        echo '</div>';
                        
                        // Action Button
                        echo '<div class="flex items-center space-x-3">';
                        echo '<span class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-500 to-pink-500 text-white text-sm font-semibold rounded-full shadow-lg hover:shadow-xl transition-shadow">';
                        echo '<i class="fas fa-comment-dots mr-2"></i>ตอบกลับ';
                        echo '</span>';
                        echo '<i class="fas fa-chevron-right text-purple-400"></i>';
                        echo '</div>';
                        
                        echo '</a>';
                        $index++;
                    }
                } else {
                    echo '<div class="text-center py-16">';
                    echo '<div class="inline-block p-6 bg-purple-50 rounded-full mb-4">';
                    echo '<i class="fas fa-inbox text-6xl text-purple-300"></i>';
                    echo '</div>';
                    echo '<p class="text-xl font-medium text-gray-600 mb-2">ยังไม่มีการสนทนา</p>';
                    echo '<p class="text-gray-400">เมื่อมีผู้ใช้ส่งข้อความมา จะแสดงที่นี่</p>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl p-6 shadow-lg border border-purple-100 hover-lift">
            <div class="flex items-center space-x-4">
                <div class="p-4 bg-gradient-to-br from-purple-400 to-pink-400 rounded-xl">
                    <i class="fas fa-comments text-white text-2xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">การสนทนาทั้งหมด</p>
                    <p class="text-3xl font-bold text-gray-800"><?php echo $result->num_rows; ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl p-6 shadow-lg border border-purple-100 hover-lift">
            <div class="flex items-center space-x-4">
                <div class="p-4 bg-gradient-to-br from-green-400 to-emerald-400 rounded-xl">
                    <i class="fas fa-check-circle text-white text-2xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">สถานะ</p>
                    <p class="text-xl font-bold text-green-600">พร้อมให้บริการ</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl p-6 shadow-lg border border-purple-100 hover-lift">
            <div class="flex items-center space-x-4">
                <div class="p-4 bg-gradient-to-br from-blue-400 to-cyan-400 rounded-xl">
                    <i class="fas fa-clock text-white text-2xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">เวลาตอบกลับเฉลี่ย</p>
                    <p class="text-xl font-bold text-gray-800">< 1 ชม.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
