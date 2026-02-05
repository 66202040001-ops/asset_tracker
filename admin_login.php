<?php
include 'db.php';
include 'header.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $result = $conn->query("SELECT * FROM users WHERE username = '$username'");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            // Restriction: Only Admins can use this
            if ($row['role'] === 'admin') {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['fullname'] = $row['fullname'];
                $_SESSION['role'] = $row['role'];
                
                // Update login count
                $conn->query("UPDATE users SET login_count = login_count + 1 WHERE id = " . $row['id']);
                
                echo "<script>window.location.href='dashboard.php';</script>";
                exit();
            } else {
                $error = "หน้านี้สำหรับผู้ดูแลระบบเท่านั้น";
            }
        } else { 
            $error = "รหัสผ่านไม่ถูกต้อง"; 
        }
    } else { 
        $error = "ไม่พบผู้ชื่อผู้ใช้งานนี้"; 
    }
}
?>

<style>
/* Animated gradient background - same as regular login */
@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
body {
    background: linear-gradient(-45deg, #8f4696, #a855f7, #ec4899, #8b5cf6);
    background-size: 400% 400%;
    animation: gradientShift 15s ease infinite;
}
/* Enhanced glow effect for admin */
.admin-glow {
    box-shadow: 0 0 30px rgba(139, 92, 246, 0.4), 0 0 60px rgba(139, 92, 246, 0.2);
}
</style>

<div class="flex justify-center items-center min-h-[80vh] animate-fade-in">
    <div class="w-full max-w-md">
        <div class="bg-white/95 backdrop-blur-lg rounded-2xl shadow-2xl overflow-hidden border border-white/20 hover-lift admin-glow">
            <!-- Header with gradient and admin badge -->
            <div class="gradient-primary text-white text-center py-6 relative overflow-hidden">
                <div class="absolute inset-0 bg-white/10"></div>
                <div class="relative z-10">
                    <div class="inline-block p-3 bg-white/20 rounded-full mb-2 animate-bounce-subtle">
                        <i class="fas fa-user-shield text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold">Admin Login</h3>
                    <p class="text-purple-100 text-sm mt-1">ระบบผู้ดูแล</p>
                    <div class="mt-2">
                        <span class="inline-block px-3 py-1 bg-white/20 border border-white/30 rounded-full text-xs font-semibold backdrop-blur-sm">
                            <i class="fas fa-crown mr-1"></i>
                            ADMIN ACCESS ONLY
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="p-8">
                <?php if(isset($error)): ?>
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-lg mb-6 animate-slide-up" role="alert">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <span><?php echo $error; ?></span>
                        </div>
                    </div>
                <?php endif; ?>
                
                <form method="post" class="space-y-6">
                    <div class="group">
                        <label for="username" class="block text-gray-700 text-sm font-semibold mb-2">
                            <i class="fas fa-user-cog mr-1 text-primary"></i>
                            Admin Username
                        </label>
                        <input type="text" name="username" 
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-primary focus:ring-4 focus:ring-purple-100 transition-all duration-200 placeholder-gray-400" 
                               required placeholder="กรอก Admin Username">
                    </div>
                    
                    <div class="group">
                        <label for="password" class="block text-gray-700 text-sm font-semibold mb-2">
                            <i class="fas fa-key mr-1 text-primary"></i>
                            Admin Password
                        </label>
                        <input type="password" name="password" 
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-primary focus:ring-4 focus:ring-purple-100 transition-all duration-200 placeholder-gray-400" 
                               required placeholder="กรอก Admin Password">
                    </div>
                    
                    <button type="submit" name="login" 
                            class="w-full gradient-primary text-white font-bold py-3 px-6 rounded-xl hover:shadow-2xl transform hover:scale-[1.02] transition-all duration-200 flex items-center justify-center space-x-2">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Admin Login</span>
                    </button>
                </form>
                
                <div class="mt-6 text-center">
                    <p class="text-gray-600 text-sm">
                        <a href="login.php" class="text-primary hover:text-primary-dark font-semibold hover:underline transition-colors flex items-center justify-center space-x-1">
                            <i class="fas fa-arrow-left"></i>
                            <span>กลับสู่หน้าล็อคอินปกติ</span>
                        </a>
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Security badge -->
        <div class="text-center mt-6 text-white/80 text-sm">
            <i class="fas fa-shield-alt mr-1"></i>
            ระบบรักษาความปลอดภัยระดับสูง
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
