<?php
require_once '../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error'] = "คุณไม่มีสิทธิ์เข้าถึงหน้านี้";
    header("Location: ../index.php");
    exit;
}

// Handle Status Update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['booking_id']) && isset($_POST['status'])) {
    $booking_id = (int)$_POST['booking_id'];
    $status = $_POST['status'];
    
    if (in_array($status, ['pending', 'confirmed', 'cancelled'])) {
        $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        if ($stmt->execute([$status, $booking_id])) {
            $_SESSION['success'] = "อัปเดตสถานะการจองเรียบร้อยแล้ว";
        } else {
            $_SESSION['error'] = "เกิดข้อผิดพลาดในการอัปเดตสถานะ";
        }
    }
    header("Location: bookings.php");
    exit;
}

// Get all bookings
$stmt = $conn->query("
    SELECT b.*, u.fullname, u.email, r.room_name, h.name as hotel_name 
    FROM bookings b 
    JOIN users u ON b.user_id = u.id 
    JOIN rooms r ON b.room_id = r.id 
    JOIN hotels h ON r.hotel_id = h.id 
    ORDER BY b.created_at DESC
");
$bookings = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="flex flex-col md:flex-row bg-gray-100 min-h-screen">
    
    <!-- Admin Sidebar -->
    <?php include 'includes/sidebar.php'; ?>
    
    <!-- Admin Content -->
    <div class="flex-1 p-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">จัดการการจอง</h1>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 text-sm border-b border-gray-200">
                            <th class="py-3 px-6 font-medium">รหัสอ้างอิง</th>
                            <th class="py-3 px-6 font-medium">ผู้จอง / อีเมล</th>
                            <th class="py-3 px-6 font-medium">โรงแรม / ห้อง</th>
                            <th class="py-3 px-6 font-medium">วันที่เข้าพัก</th>
                            <th class="py-3 px-6 font-medium">สถานะ</th>
                            <th class="py-3 px-6 font-medium text-center">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php if(count($bookings) > 0): ?>
                            <?php foreach($bookings as $booking): ?>
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="py-3 px-6">#<?php echo str_pad($booking['id'], 5, '0', STR_PAD_LEFT); ?></td>
                                <td class="py-3 px-6">
                                    <div class="font-medium text-gray-900"><?php echo htmlspecialchars($booking['fullname']); ?></div>
                                    <div class="text-xs text-gray-500"><?php echo htmlspecialchars($booking['email']); ?></div>
                                </td>
                                <td class="py-3 px-6">
                                    <div class="font-medium text-primary"><?php echo htmlspecialchars($booking['hotel_name']); ?></div>
                                    <div class="text-xs text-gray-500"><?php echo htmlspecialchars($booking['room_name']); ?> (<?php echo $booking['guests']; ?> ท่าน)</div>
                                </td>
                                <td class="py-3 px-6 text-gray-600">
                                    <div class="text-xs">
                                        <span class="font-medium text-gray-800">In:</span> <?php echo date('d M Y', strtotime($booking['checkin_date'])); ?>
                                    </div>
                                    <div class="text-xs mt-1">
                                        <span class="font-medium text-gray-800">Out:</span> <?php echo date('d M Y', strtotime($booking['checkout_date'])); ?>
                                    </div>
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
                                <td class="py-3 px-6 text-center">
                                    <form method="POST" action="" class="inline-block">
                                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                        <select name="status" onchange="this.form.submit()" class="border-gray-300 rounded text-xs py-1 pl-2 pr-6 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                            <option value="pending" <?php echo $booking['status'] == 'pending' ? 'selected' : ''; ?>>รอตรวจสอบ</option>
                                            <option value="confirmed" <?php echo $booking['status'] == 'confirmed' ? 'selected' : ''; ?>>ยืนยัน</option>
                                            <option value="cancelled" <?php echo $booking['status'] == 'cancelled' ? 'selected' : ''; ?>>ยกเลิก</option>
                                        </select>
                                    </form>
                                </td>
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
