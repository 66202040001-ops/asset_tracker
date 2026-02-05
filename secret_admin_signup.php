<?php
include 'header.php'; // Use shared header for consistency

if (isset($_POST['register_admin'])) {
    $username = $_POST['username'];
    $fullname = $_POST['fullname'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'admin';

    $sql = "INSERT INTO users (username, password, fullname, role) VALUES ('$username', '$password', '$fullname', '$role')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('สร้างบัญชี Admin สำเร็จ!'); window.location='login.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<div class="flex justify-center mt-12">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-lg shadow-2xl overflow-hidden">
            <div class="bg-red-600 text-white text-center py-4">
                <h3 class="text-2xl font-medium">
                    <i class="fas fa-user-shield mr-2"></i>Setup Admin
                </h3>
            </div>
            <div class="p-6">
                <form method="post">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2">Username</label>
                        <input type="text" name="username" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 focus:border-transparent" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2">ชื่อ-นามสกุล</label>
                        <input type="text" name="fullname" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 focus:border-transparent" placeholder="เช่น กรณ์ดนัย แตกช่อ" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2">Password</label>
                        <input type="password" name="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600 focus:border-transparent" required>
                    </div>
                    <button type="submit" name="register_admin" class="w-full bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                        <i class="fas fa-check-circle mr-1"></i> สร้างบัญชีผู้ดูแลระบบ
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>