<?php
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<tr><td colspan='5' class='px-6 py-4 text-center text-red-600'>กรุณาเข้าสู่ระบบก่อนใช้งาน</td></tr>";
    exit();
}

$output = '';

// ตรวจสอบว่ามีการส่งค่าค้นหามาหรือไม่
if(isset($_POST["query"])) {
    $search = mysqli_real_escape_string($conn, $_POST["query"]);
    $query = "
    SELECT * FROM assets 
    WHERE asset_code LIKE '%".$search."%'
    OR asset_name LIKE '%".$search."%'
    OR building LIKE '%".$search."%' 
    OR room LIKE '%".$search."%'
    ORDER BY id DESC
    ";
} else {
    // ถ้าไม่มีการค้นหา ให้ดึงข้อมูลทั้งหมด
    $query = "SELECT * FROM assets ORDER BY id DESC";
}

$result = $conn->query($query);

if($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $output .= '<tr class="hover:bg-gray-50">';
        $output .= '<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">'.$row["asset_code"].'</td>';
        $output .= '<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">'.$row["asset_name"].'</td>';
        
        // Show "Added By" only for Admin
        if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'){
            $output .= '<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">'.$row["added_by"].'</td>';
        }
        
        $output .= '<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">'.$row["building"].' / '.$row["room"].'</td>';
        
        // Show "Manage" (Edit/Delete) only for Admin
        if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'){
            $output .= '
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <a href="edit_asset.php?id='.$row["id"].'" class="inline-flex items-center px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white text-xs rounded transition duration-200 mr-2">
                    <i class="fas fa-edit mr-1"></i> แก้ไข
                </a>
                <a href="manage_assets.php?delete='.$row["id"].'" class="inline-flex items-center px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-xs rounded transition duration-200" onclick="return confirm(\'ยืนยันการลบ?\');">
                    <i class="fas fa-trash mr-1"></i> ลบ
                </a>
            </td>';
        }
        
        $output .= '</tr>';
    }
} else {
    $output .= '<tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">ไม่พบข้อมูลครุภัณฑ์</td></tr>';
}

echo $output;
?>