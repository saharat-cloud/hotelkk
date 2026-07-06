<?php
require_once '../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error'] = "คุณไม่มีสิทธิ์เข้าถึงหน้านี้";
    header("Location: ../index.php");
    exit;
}

// Handle Delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM hotels WHERE id = ?");
    if ($stmt->execute([$id])) {
        $_SESSION['success'] = "ลบข้อมูลโรงแรมเรียบร้อยแล้ว";
    } else {
        $_SESSION['error'] = "เกิดข้อผิดพลาดในการลบข้อมูล";
    }
    header("Location: hotels.php");
    exit;
}

// Get all hotels
$stmt = $conn->query("SELECT * FROM hotels ORDER BY id DESC");
$hotels = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="flex flex-col md:flex-row bg-gray-100 min-h-screen">
    
    <!-- Admin Sidebar -->
    <?php include 'includes/sidebar.php'; ?>
    
    <!-- Admin Content -->
    <div class="flex-1 p-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">จัดการโรงแรม</h1>
            <a href="hotel_form.php" class="bg-primary hover:bg-blue-800 text-white font-bold py-2 px-4 rounded-md transition-colors flex items-center">
                <i class="fa-solid fa-plus mr-2"></i> เพิ่มโรงแรมใหม่
            </a>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 text-sm border-b border-gray-200">
                            <th class="py-3 px-6 font-medium">ID</th>
                            <th class="py-3 px-6 font-medium">รูปภาพ</th>
                            <th class="py-3 px-6 font-medium">ชื่อโรงแรม</th>
                            <th class="py-3 px-6 font-medium">จังหวัด</th>
                            <th class="py-3 px-6 font-medium">เรตติ้ง</th>
                            <th class="py-3 px-6 font-medium text-center">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php if(count($hotels) > 0): ?>
                            <?php foreach($hotels as $hotel): ?>
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="py-3 px-6"><?php echo $hotel['id']; ?></td>
                                <td class="py-3 px-6">
                                    <img src="<?php echo htmlspecialchars($hotel['image']); ?>" alt="" class="w-16 h-12 object-cover rounded">
                                </td>
                                <td class="py-3 px-6 font-medium text-gray-900"><?php echo htmlspecialchars($hotel['name']); ?></td>
                                <td class="py-3 px-6"><?php echo htmlspecialchars($hotel['province']); ?></td>
                                <td class="py-3 px-6">
                                    <span class="bg-yellow-100 text-yellow-800 py-1 px-2 rounded text-xs font-bold">
                                        <i class="fa-solid fa-star mr-1"></i><?php echo $hotel['rating']; ?>
                                    </span>
                                </td>
                                <td class="py-3 px-6 text-center">
                                    <a href="hotel_form.php?id=<?php echo $hotel['id']; ?>" class="text-blue-500 hover:text-blue-700 mx-1" title="แก้ไข">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="hotels.php?delete=<?php echo $hotel['id']; ?>" onclick="confirmAction(event, 'ยืนยันการลบ?', 'ข้อมูลโรงแรมและห้องพักที่เกี่ยวข้องจะถูกลบทั้งหมด')" class="text-red-500 hover:text-red-700 mx-1" title="ลบ">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-500">ยังไม่มีข้อมูลโรงแรม</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
</div>

<?php include '../includes/footer.php'; ?>
