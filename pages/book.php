<?php
require_once '../config/database.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "กรุณาเข้าสู่ระบบก่อนทำการจอง";
    header("Location: ../auth/login.php");
    exit;
}

if (!isset($_GET['room_id']) || empty($_GET['room_id'])) {
    header("Location: hotels.php");
    exit;
}

$room_id = $_GET['room_id'];
$user_id = $_SESSION['user_id'];

// Get room and hotel info
$stmt = $conn->prepare("
    SELECT r.*, h.name as hotel_name, h.province 
    FROM rooms r 
    JOIN hotels h ON r.hotel_id = h.id 
    WHERE r.id = ?
");
$stmt->execute([$room_id]);
$room = $stmt->fetch();

if (!$room) {
    header("Location: hotels.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $checkin_date = $_POST['checkin_date'];
    $checkout_date = $_POST['checkout_date'];
    $guests = $_POST['guests'];

    if (empty($checkin_date) || empty($checkout_date) || empty($guests)) {
        $_SESSION['error'] = "กรุณากรอกข้อมูลให้ครบถ้วน";
    } elseif (strtotime($checkin_date) >= strtotime($checkout_date)) {
        $_SESSION['error'] = "วันที่เช็คเอาท์ต้องอยู่หลังวันที่เช็คอิน";
    } elseif ($guests > $room['capacity']) {
        $_SESSION['error'] = "จำนวนผู้เข้าพักเกินกำหนด (สูงสุด {$room['capacity']} ท่าน)";
    } else {
        // Insert booking
        $stmt = $conn->prepare("INSERT INTO bookings (user_id, room_id, checkin_date, checkout_date, guests, status) VALUES (?, ?, ?, ?, ?, 'pending')");
        if ($stmt->execute([$user_id, $room_id, $checkin_date, $checkout_date, $guests])) {
            $_SESSION['booking_success'] = true;
        } else {
            $_SESSION['error'] = "เกิดข้อผิดพลาดในการจอง กรุณาลองใหม่อีกครั้ง";
        }
    }
}

include '../includes/header.php';
?>

<div class="max-w-4xl mx-auto my-12 px-4 sm:px-6">
    
    <?php if(isset($_SESSION['booking_success']) && $_SESSION['booking_success'] === true): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'จองห้องพักสำเร็จ!',
                    text: 'ทางเราได้รับข้อมูลการจองของคุณเรียบร้อยแล้ว และจะติดต่อกลับโดยเร็วที่สุด',
                    confirmButtonColor: '#1E3A8A',
                    confirmButtonText: 'กลับสู่หน้าแรก'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '../index.php';
                    }
                });
            });
        </script>
        <?php unset($_SESSION['booking_success']); ?>
    <?php else: ?>

    <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">ยืนยันการจองห้องพัก</h2>

    <div class="flex flex-col md:flex-row gap-8">
        
        <!-- Booking Form -->
        <div class="md:w-2/3">
            <div class="bg-white p-8 rounded-lg shadow-sm border border-gray-200">
                <h3 class="text-xl font-bold text-gray-900 mb-6 pb-2 border-b">รายละเอียดการเข้าพัก</h3>
                
                <form method="POST" action="">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="checkin_date" class="block text-sm font-medium text-gray-700 mb-1">วันที่เช็คอิน</label>
                            <input type="date" id="checkin_date" name="checkin_date" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary border py-2 px-3 text-gray-700" value="<?php echo isset($_POST['checkin_date']) ? htmlspecialchars($_POST['checkin_date']) : date('Y-m-d', strtotime('+1 day')); ?>" min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div>
                            <label for="checkout_date" class="block text-sm font-medium text-gray-700 mb-1">วันที่เช็คเอาท์</label>
                            <input type="date" id="checkout_date" name="checkout_date" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary border py-2 px-3 text-gray-700" value="<?php echo isset($_POST['checkout_date']) ? htmlspecialchars($_POST['checkout_date']) : date('Y-m-d', strtotime('+2 days')); ?>" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <label for="guests" class="block text-sm font-medium text-gray-700 mb-1">จำนวนผู้เข้าพัก</label>
                        <select id="guests" name="guests" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary border py-2 px-3 text-gray-700">
                            <?php for($i=1; $i<=$room['capacity']; $i++): ?>
                                <option value="<?php echo $i; ?>" <?php echo (isset($_POST['guests']) && $_POST['guests'] == $i) ? 'selected' : ''; ?>><?php echo $i; ?> ท่าน</option>
                            <?php endfor; ?>
                        </select>
                        <p class="mt-1 text-sm text-gray-500">ห้องพักนี้รองรับได้สูงสุด <?php echo htmlspecialchars($room['capacity']); ?> ท่าน</p>
                    </div>

                    <div class="bg-blue-50 p-4 rounded-md mb-6 border border-blue-100">
                        <h4 class="font-semibold text-primary mb-2"><i class="fa-solid fa-circle-info mr-1"></i> ข้อมูลผู้จอง</h4>
                        <p class="text-sm text-gray-700"><strong>ชื่อ-นามสกุล:</strong> <?php echo htmlspecialchars($_SESSION['fullname']); ?></p>
                        <p class="text-sm text-gray-700">ข้อมูลนี้จะถูกใช้สำหรับการติดต่อเรื่องการเข้าพัก</p>
                    </div>

                    <button type="submit" class="w-full bg-primary hover:bg-blue-800 text-white font-bold py-3 px-4 rounded-md transition-colors shadow-sm text-lg">
                        ยืนยันการจอง
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Booking Summary -->
        <div class="md:w-1/3">
            <div class="bg-gray-50 p-6 rounded-lg shadow-sm border border-gray-200 sticky top-24">
                <h3 class="text-lg font-bold text-gray-900 mb-4 pb-2 border-b">สรุปข้อมูล</h3>
                
                <div class="mb-4">
                    <img src="<?php echo htmlspecialchars($room['image']); ?>" alt="Room" class="w-full h-32 object-cover rounded-md mb-3">
                    <h4 class="font-bold text-primary"><?php echo htmlspecialchars($room['hotel_name']); ?></h4>
                    <p class="text-sm text-gray-500 mb-2"><i class="fa-solid fa-location-dot mr-1"></i> <?php echo htmlspecialchars($room['province']); ?></p>
                    <p class="font-medium text-gray-800"><?php echo htmlspecialchars($room['room_name']); ?></p>
                </div>
                
                <div class="border-t border-gray-200 pt-4 mt-4">
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">ราคาต่อคืน</span>
                        <span class="font-medium">฿<?php echo number_format($room['price']); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
    
    <?php endif; ?>

</div>

<?php include '../includes/footer.php'; ?>
