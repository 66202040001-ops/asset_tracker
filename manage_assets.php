<?php
include 'header.php';
if (!isset($_SESSION['user_id'])) { 
    echo "<script>window.location.href='login.php';</script>"; 
    exit(); 
}

// --- ส่วนการเพิ่มข้อมูล ---
if (isset($_POST['add_asset'])) {
    // Backend Protection: Only Admin can add
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
         echo "<script>alert('คุณไม่มีสิทธิ์ในการเพิ่มข้อมูล'); window.location.href='manage_assets.php';</script>";
         exit();
    }

    $code = $_POST['asset_code'];
    $name = $_POST['asset_name'];
    $added_by = $_POST['added_by'];
    $building = $_POST['building'];
    $room = $_POST['room'];

    $sql = "INSERT INTO assets (asset_code, asset_name, added_by, building, room) 
            VALUES ('$code', '$name', '$added_by', '$building', '$room')";
    if($conn->query($sql)){
        $success = "เพิ่มครุภัณฑ์สำเร็จ";
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

// --- ส่วนการลบข้อมูล ---
if (isset($_GET['delete'])) {
    // Backend Protection: Only Admin can delete
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
         echo "<script>alert('คุณไม่มีสิทธิ์ในการลบข้อมูล'); window.location.href='manage_assets.php';</script>";
         exit();
    }
    
    $id = $_GET['delete'];
    $conn->query("DELETE FROM assets WHERE id=$id");
    echo "<script>window.location.href='manage_assets.php';</script>";
}
?>

<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-medium text-gray-800">ข้อมูลครุภัณฑ์</h1>
</div>

<?php if(isset($success)): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4" role="alert">
        <?php echo $success; ?>
    </div>
<?php endif; ?>

<?php if(isset($error)): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
        <?php echo $error; ?>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 <?php echo (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') ? 'lg:grid-cols-3' : 'lg:grid-cols-1'; ?> gap-6">
    <!-- Form Section -->
    <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow-lg">
            <div class="border-b px-6 py-4">
                <h6 class="text-lg font-bold text-primary">เพิ่มครุภัณฑ์ใหม่</h6>
            </div>
            <div class="p-6">
                <form method="post">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2">เลขครุภัณฑ์</label>
                        <input type="text" name="asset_code" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="เช่น AC-2024-001" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2">ชื่อครุภัณฑ์</label>
                        <input type="text" name="asset_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2">ผู้เพิ่ม (เลือกชื่อ)</label>
                        <select name="added_by" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            <?php 
                            $users_result = $conn->query("SELECT username FROM users");
                            while($u = $users_result->fetch_assoc()): ?>
                                <option value="<?php echo $u['username']; ?>"><?php echo $u['username']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2">สถานที่/อาคาร</label>
                        <input type="text" name="building" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-medium mb-2">ห้อง</label>
                        <input type="text" name="room" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" required>
                    </div>
                    <button type="submit" name="add_asset" class="w-full bg-primary hover:bg-primary-dark text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                        <i class="fas fa-plus-circle mr-1"></i> บันทึกข้อมูล
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Table Section -->
    <div class="<?php echo (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') ? 'lg:col-span-2' : 'lg:col-span-1'; ?>">
        <div class="bg-white rounded-lg shadow-lg">
            <div class="border-b px-6 py-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <h6 class="text-lg font-bold text-primary">รายการครุภัณฑ์ทั้งหมด</h6>
                <div class="flex gap-2">
                    <div class="flex-1 md:w-64">
                        <input type="text" id="search_text" class="w-full px-4 py-2 bg-gray-100 border-0 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary" placeholder="ค้นหาครุภัณฑ์...">
                    </div>
                    <button class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg transition duration-200" type="button">
                        <i class="fas fa-search fa-sm"></i>
                    </button>
                    <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition duration-200" onclick="exportPDF()">
                        <i class="fas fa-file-pdf"></i> PDF
                    </button>
                </div>
            </div>
            <div class="p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200" id="dataTable">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">เลขครุภัณฑ์</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ชื่อ</th>
                                <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ผู้เพิ่ม</th>
                                <?php endif; ?>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">สถานที่</th>
                                <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">จัดการ</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody id="result_area" class="bg-white divide-y divide-gray-200">
                            <!-- Data from AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
$(document).ready(function(){
    load_data();
    function load_data(query) {
        $.ajax({
            url:"search_asset.php",
            method:"POST",
            data:{query:query},
            success:function(data) {
                $('#result_area').html(data);
            }
        });
    }
    $('#search_text').keyup(function(){
        var search = $(this).val();
        load_data(search);
    });
});

function exportPDF() {
    const element = document.getElementById('dataTable');
    const opt = {
      margin:       10,
      filename:     'assets_report.pdf',
      image:        { type: 'jpeg', quality: 0.98 },
      html2canvas:  { scale: 2 },
      jsPDF:        { unit: 'mm', format: 'a4', orientation: 'landscape' }
    };
    html2pdf().set(opt).from(element).save();
}
</script>

<?php include 'footer.php'; ?>