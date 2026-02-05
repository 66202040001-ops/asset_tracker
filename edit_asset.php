<?php
include 'header.php';

// Access Check: Only Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "<script>window.location.href='login.php';</script>";
    exit();
}

$id = isset($_GET['id']) ? $_GET['id'] : '';
if(empty($id)){
    echo "<script>window.location.href='manage_assets.php';</script>";
}

// Update Logic
if (isset($_POST['update_asset'])) {
    $code = $_POST['asset_code'];
    $name = $_POST['asset_name'];
    $building = $_POST['building'];
    $room = $_POST['room'];
    
    $sql = "UPDATE assets SET asset_code='$code', asset_name='$name', building='$building', room='$room' WHERE id=$id";
    
    if($conn->query($sql)){
        echo "<script>alert('แก้ไขข้อมูลสำเร็จ'); window.location.href='manage_assets.php';</script>";
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

// Fetch Current Data
$result = $conn->query("SELECT * FROM assets WHERE id=$id");
if($result->num_rows == 0){
    echo "<div class='container mt-5'>ไม่พบข้อมูล</div>";
    exit();
}
$row = $result->fetch_assoc();
?>

<div class="flex justify-center">
    <div class="w-full max-w-2xl">
        <div class="bg-white rounded-lg shadow-lg">
            <div class="border-b px-6 py-4">
                <h6 class="text-lg font-bold text-primary">แก้ไขข้อมูลครุภัณฑ์</h6>
            </div>
            <div class="p-6">
                <?php if(isset($error)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <form method="post">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2">เลขครุภัณฑ์</label>
                        <input type="text" name="asset_code" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" value="<?php echo $row['asset_code']; ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2">ชื่อครุภัณฑ์</label>
                        <input type="text" name="asset_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" value="<?php echo $row['asset_name']; ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2">ผู้เพิ่ม</label>
                        <input type="text" class="w-full px-4 py-2 bg-gray-100 border border-gray-300 rounded-lg" value="<?php echo $row['added_by']; ?>" disabled>
                        <small class="text-gray-500 text-sm">ไม่สามารถแก้ไขผู้เพิ่มได้</small>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2">ตึก</label>
                        <input type="text" name="building" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" value="<?php echo $row['building']; ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2">ห้อง</label>
                        <input type="text" name="room" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" value="<?php echo $row['room']; ?>" required>
                    </div>
                    
                    <div class="flex justify-between">
                        <a href="manage_assets.php" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                            <i class="fas fa-arrow-left mr-1"></i> ยกเลิก
                        </a>
                        <button type="submit" name="update_asset" class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                            <i class="fas fa-save mr-1"></i> บันทึกการแก้ไข
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
