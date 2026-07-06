<?php
require_once '../config/database.php';
session_start();

// Admin access control
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error'] = "คุณไม่มีสิทธิ์เข้าถึงหน้านี้";
    header("Location: ../index.php");
    exit;
}

// Get stats
$stats = [];

$stmt = $conn->query("SELECT COUNT(*) FROM hotels");
$stats['hotels'] = $stmt->fetchColumn();

$stmt = $conn->query("SELECT COUNT(*) FROM rooms");
$stats['rooms'] = $stmt->fetchColumn();

$stmt = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'user'");
$stats['users'] = $stmt->fetchColumn();

$stmt = $conn->query("SELECT COUNT(*) FROM bookings");
$stats['bookings'] = $stmt->fetchColumn();

// Get recent bookings
$stmt = $conn->query("
    SELECT b.*, u.fullname, r.room_name, h.name as hotel_name 
    FROM bookings b 
    JOIN users u ON b.user_id = u.id 
    JOIN rooms r ON b.room_id = r.id 
    JOIN hotels h ON r.hotel_id = h.id 
    ORDER BY b.created_at DESC 
    LIMIT 10
");
$recent_bookings = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="flex flex-col md:flex-row bg-gray-100 min-h-screen">
    
    <!-- Admin Sidebar -->
    <?php include 'includes/sidebar.php'; ?>
    
    <!-- Admin Content -->
    <div class="flex-1 p-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">ภาพรวมระบบ (Overview)</h1>
        
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 border-l-4 border-l-primary">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">โรงแรมทั้งหมด</p>
                        <h3 class="text-3xl font-bold text-gray-800"><?php echo number_format($stats['hotels']); ?></h3>
                    </div>
                    <div class="text-primary bg-blue-50 p-3 rounded-full">
                        <i class="fa-solid fa-hotel text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 border-l-4 border-l-green-500">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">ห้องพักทั้งหมด</p>
                        <h3 class="text-3xl font-bold text-gray-800"><?php echo number_format($stats['rooms']); ?></h3>
                    </div>
                    <div class="text-green-500 bg-green-50 p-3 rounded-full">
                        <i class="fa-solid fa-bed text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 border-l-4 border-l-purple-500">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">การจองทั้งหมด</p>
                        <h3 class="text-3xl font-bold text-gray-800"><?php echo number_format($stats['bookings']); ?></h3>
                    </div>
                    <div class="text-purple-500 bg-purple-50 p-3 rounded-full">
                        <i class="fa-solid fa-calendar-check text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 border-l-4 border-l-orange-500">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">ผู้ใช้งานทั้งหมด</p>
                        <h3 class="text-3xl font-bold text-gray-800"><?php echo number_format($stats['users']); ?></h3>
                    </div>
                    <div class="text-orange-500 bg-orange-50 p-3 rounded-full">
                        <i class="fa-solid fa-users text-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Bookings Table -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-800">รายการจองล่าสุด</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 text-sm border-b border-gray-200">
                            <th class="py-3 px-6 font-medium">รหัสอ้างอิง</th>
                            <th class="py-3 px-6 font-medium">ผู้จอง</th>
                            <th class="py-3 px-6 font-medium">โรงแรม / ห้อง</th>
                            <th class="py-3 px-6 font-medium">วันที่เข้าพัก</th>
                            <th class="py-3 px-6 font-medium">สถานะ</th>
                            <th class="py-3 px-6 font-medium">วันที่จอง</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php if(count($recent_bookings) > 0): ?>
                            <?php foreach($recent_bookings as $booking): ?>
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="py-3 px-6">#<?php echo str_pad($booking['id'], 5, '0', STR_PAD_LEFT); ?></td>
                                <td class="py-3 px-6 font-medium text-gray-900"><?php echo htmlspecialchars($booking['fullname']); ?></td>
                                <td class="py-3 px-6">
                                    <div class="font-medium text-primary"><?php echo htmlspecialchars($booking['hotel_name']); ?></div>
                                    <div class="text-xs text-gray-500"><?php echo htmlspecialchars($booking['room_name']); ?></div>
                                </td>
                                <td class="py-3 px-6 text-gray-600">
                                    <?php echo date('d M Y', strtotime($booking['checkin_date'])); ?> - <br>
                                    <?php echo date('d M Y', strtotime($booking['checkout_date'])); ?>
                                </td>
                                <td class="py-3 px-6">
                                    <?php 
                                        if($booking['status'] == 'pending') {
                                            echo '<span class="bg-yellow-100 text-yellow-800 py-1 px-3 rounded-full text-xs font-medium">รอตรวจสอบ</span>';
                                        } elseif($booking['status'] == 'confirmed') {
                                            echo '<span class="bg-green-100 text-green-800 py-1 px-3 rounded-full text-xs font-medium">ยืนยันแล้ว</span>';
                                        } else {
                                            echo '<span class="bg-red-100 text-red-800 py-1 px-3 rounded-full text-xs font-medium">ยกเลิก</span>';
                                        }
                                    ?>
                                </td>
                                <td class="py-3 px-6 text-gray-500"><?php echo date('d/m/Y H:i', strtotime($booking['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-500">ไม่มีข้อมูลการจอง</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
</div>

<?php include '../includes/footer.php'; ?>
