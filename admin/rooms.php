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
    $stmt = $conn->prepare("DELETE FROM rooms WHERE id = ?");
    if ($stmt->execute([$id])) {
        $_SESSION['success'] = "ลบข้อมูลห้องพักเรียบร้อยแล้ว";
    } else {
        $_SESSION['error'] = "เกิดข้อผิดพลาดในการลบข้อมูล";
    }
    header("Location: rooms.php");
    exit;
}

// Get all rooms with hotel info
$stmt = $conn->query("
    SELECT r.*, h.name as hotel_name 
    FROM rooms r 
    JOIN hotels h ON r.hotel_id = h.id 
    ORDER BY r.id DESC
");
$rooms = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="flex flex-col md:flex-row bg-gray-100 min-h-screen">
    
    <!-- Admin Sidebar -->
    <?php include 'includes/sidebar.php'; ?>
    
    <!-- Admin Content -->
    <div class="flex-1 p-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">จัดการห้องพัก</h1>
            <a href="room_form.php" class="bg-primary hover:bg-blue-800 text-white font-bold py-2 px-4 rounded-md transition-colors flex items-center">
                <i class="fa-solid fa-plus mr-2"></i> เพิ่มห้องพักใหม่
            </a>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 text-sm border-b border-gray-200">
                            <th class="py-3 px-6 font-medium">ID</th>
                            <th class="py-3 px-6 font-medium">รูปภาพ</th>
                            <th class="py-3 px-6 font-medium">ชื่อห้องพัก</th>
                            <th class="py-3 px-6 font-medium">โรงแรม</th>
                            <th class="py-3 px-6 font-medium">ราคา/คืน</th>
                            <th class="py-3 px-6 font-medium">ความจุ (คน)</th>
                            <th class="py-3 px-6 font-medium text-center">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php if(count($rooms) > 0): ?>
                            <?php foreach($rooms as $room): ?>
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="py-3 px-6"><?php echo $room['id']; ?></td>
                                <td class="py-3 px-6">
                                    <img src="<?php echo htmlspecialchars($room['image']); ?>" alt="" class="w-16 h-12 object-cover rounded">
                                </td>
                                <td class="py-3 px-6 font-medium text-gray-900"><?php echo htmlspecialchars($room['room_name']); ?></td>
                                <td class="py-3 px-6 text-primary"><?php echo htmlspecialchars($room['hotel_name']); ?></td>
                                <td class="py-3 px-6">฿<?php echo number_format($room['price']); ?></td>
                                <td class="py-3 px-6 text-center"><?php echo $room['capacity']; ?></td>
                                <td class="py-3 px-6 text-center">
                                    <a href="room_form.php?id=<?php echo $room['id']; ?>" class="text-blue-500 hover:text-blue-700 mx-1" title="แก้ไข">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="rooms.php?delete=<?php echo $room['id']; ?>" onclick="confirmAction(event, 'ยืนยันการลบ?', 'ข้อมูลห้องพักและประวัติการจองห้องนี้จะถูกลบทั้งหมด')" class="text-red-500 hover:text-red-700 mx-1" title="ลบ">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="py-8 text-center text-gray-500">ยังไม่มีข้อมูลห้องพัก</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
</div>

<?php include '../includes/footer.php'; ?>
