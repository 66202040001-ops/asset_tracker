<?php
include 'header.php';
if (!isset($_SESSION['user_id'])) { 
    echo "<script>window.location.href='login.php';</script>"; 
    exit(); 
}

$user_id = $_SESSION['user_id'];
$msg = "";

// ส่วนของการอัปโหลดรูปภาพ
if (isset($_POST['upload_photo'])) {
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }

    $file_extension = pathinfo($_FILES["profile_image"]["name"], PATHINFO_EXTENSION);
    $new_filename = "user_" . $user_id . "_" . time() . "." . $file_extension;
    $target_file = $target_dir . $new_filename;

    if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
        $conn->query("UPDATE users SET profile_image = '$target_file' WHERE id = $user_id");
        $msg = "อัปโหลดรูปโปรไฟล์สำเร็จ!";
    } else {
        $msg = "เกิดข้อผิดพลาดในการอัปโหลด";
    }
}

// ดึงข้อมูลล่าสุดมาแสดง
$user = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();
?>

<div class="flex justify-center">
    <div class="w-full max-w-2xl">
        <div class="bg-white rounded-lg shadow-lg">
            <div class="border-b px-6 py-4">
                <h6 class="text-lg font-bold text-primary">โปรไฟล์ของฉัน</h6>
            </div>
            <div class="p-6 text-center">
                <?php if($msg): ?> 
                    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4 relative" role="alert">
                        <?php echo $msg; ?>
                    </div> 
                <?php endif; ?>
                
                <div class="mb-6">
                    <?php 
                    $profile_src = "https://via.placeholder.com/150";
                    if (!empty($user['profile_image']) && file_exists($user['profile_image'])) {
                        $profile_src = $user['profile_image'];
                    }
                    ?>
                    <img src="<?php echo $profile_src; ?>" class="rounded-full border-4 border-gray-200 shadow-md mx-auto" style="width: 150px; height: 150px; object-fit: cover;">
                </div>

                <form method="post" enctype="multipart/form-data">
                    <div class="mb-4 text-left">
                        <label class="block text-gray-700 text-sm font-bold mb-2">ชื่อ-นามสกุล</label>
                        <input type="text" class="w-full px-4 py-2 bg-gray-100 border border-gray-300 rounded-lg" value="<?php echo $user['fullname']; ?>" readonly>
                        <small class="text-gray-500 text-sm"><i class="fas fa-info-circle"></i> หากต้องการเปลี่ยนชื่อ กรุณาติดต่อ Admin</small>
                    </div>
                    <div class="mb-4 text-left">
                        <label class="block text-gray-700 text-sm font-bold mb-2">เปลี่ยนรูปโปรไฟล์</label>
                        <input type="file" name="profile_image" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary" accept="image/*" required>
                    </div>
                    <button type="submit" name="upload_photo" class="w-full bg-primary hover:bg-primary-dark text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                        <i class="fas fa-cloud-upload-alt mr-1"></i> บันทึกรูปภาพ
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>